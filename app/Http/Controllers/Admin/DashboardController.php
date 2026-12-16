<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = $this->systemStats();
        $recentUsers = User::latest()->take(5)->get();

        $recentExams = Exam::with('teacher')
            ->latest()
            ->take(5)
            ->get();

        $completedAttempts = ExamAttempt::with('exam')
            ->where('status', 'completed')
            ->get();
        $percentageScores = $completedAttempts
            ->map(function (ExamAttempt $attempt): ?float {
                if (($attempt->total_score ?? 0) <= 0) {
                    return null;
                }

                return ((float) $attempt->score / (float) $attempt->total_score) * 100;
            })
            ->filter(fn (?float $score): bool => $score !== null);
        $passedAttempts = $completedAttempts
            ->filter(fn (ExamAttempt $attempt): bool => ($attempt->exam?->passing_score ?? 0) > 0
                && (float) $attempt->score >= (float) $attempt->exam->passing_score)
            ->count();

        $overview = [
            'departments' => DB::table('departments')->count(),
            'subjects' => Subject::count(),
            'published_exams' => Exam::where('status', 'published')->count(),
            'draft_exams' => Exam::where('status', 'draft')->count(),
            'closed_exams' => Exam::where('status', 'closed')->count(),
            'completed_attempts' => $completedAttempts->count(),
            'ongoing_attempts' => ExamAttempt::where('status', 'ongoing')->count(),
            'average_percentage' => $percentageScores->isNotEmpty() ? round($percentageScores->average(), 1) : 0,
            'pass_rate' => $completedAttempts->isNotEmpty() ? round(($passedAttempts / $completedAttempts->count()) * 100, 1) : 0,
            'active_students' => ExamAttempt::distinct('student_id')->count('student_id'),
        ];

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentExams', 'overview'));
    }

    public function analytics(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $stats = $this->systemStats();
        $analytics = $this->analyticsSummary($filters);
        $departmentComparisons = $this->departmentComparisons($filters);
        $studentAttempts = $this->studentAttempts($filters);

        $departments = DB::table('departments')
            ->orderBy('name')
            ->get(['id', 'name']);

        $classes = DB::table('classes as classes')
            ->leftJoin('departments', 'departments.id', '=', 'classes.department_id')
            ->orderBy('departments.name')
            ->orderBy('classes.name')
            ->get([
                'classes.id',
                'classes.name',
                'departments.name as department_name',
            ]);

        $subjects = Subject::query()->orderBy('name')->get(['id', 'name']);
        $charts = $this->analyticsCharts($filters, $departmentComparisons);

        return view('admin.analytics.index', compact(
            'stats',
            'analytics',
            'departmentComparisons',
            'studentAttempts',
            'departments',
            'classes',
            'subjects',
            'filters',
            'charts'
        ));
    }

    public function export(Request $request): JsonResponse|Response|StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $format = $request->validate([
            'format' => ['nullable', Rule::in(['csv', 'pdf', 'xlsx'])],
        ])['format'] ?? 'csv';

        $analytics = $this->analyticsSummary($filters);
        $stats = [
            'Users' => User::count(),
            'Teachers' => User::where('role', 'teacher')->count(),
            'Students' => User::where('role', 'student')->count(),
            'Classes' => SchoolClass::count(),
            'Departments' => DB::table('departments')->count(),
            'Subjects' => Subject::count(),
            'Examinations' => Exam::count(),
            'Published Examinations' => Exam::where('status', 'published')->count(),
            'All Exam Attempts' => ExamAttempt::count(),
            'Completed Exam Attempts' => ExamAttempt::where('status', 'completed')->count(),
            'Filtered Completed Attempts' => $analytics->attempts_count,
            'Students With Scores' => $analytics->students_count,
            'Classes With Results' => $analytics->classes_count,
            'Average Score (%)' => (int) round((float) $analytics->average_percentage),
            'Highest Score (%)' => (int) round((float) $analytics->highest_percentage),
            'Lowest Score (%)' => (int) round((float) $analytics->lowest_percentage),
        ];

        if ($format === 'pdf') {
            $charts = $this->analyticsCharts($filters, $this->departmentComparisons($filters));
            $reportCharts = $this->chartReportData($charts);
            $html = view('reports.system', compact('stats', 'filters', 'analytics', 'reportCharts'))->render();
            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="admin-analytics-'.now()->format('Ymd-His').'.pdf"',
            ]);
        } elseif ($format === 'xlsx') {
            $charts = $this->analyticsCharts($filters, $this->departmentComparisons($filters));
            $reportCharts = $this->chartReportData($charts);
            $rows = [
                ['Analytics Overview', 'Value'],
                ...collect($stats)->map(fn ($value, $metric) => [$metric, $value])->values()->all(),
                [],
            ];

            foreach ($reportCharts as $chart) {
                $rows[] = [$chart['title'], 'Category', 'Measure', 'Value'];
                foreach ($chart['rows'] as $row) {
                    $value = $row['unit'] === '%' ? (int) round((float) $row['value']) : (int) $row['value'];
                    $rows[] = ['', $row['category'], $row['metric'], $value];
                }
                $rows[] = [];
            }

            $rows[] = ['Student Results', 'Student ID', 'Department', 'Class', 'Subject', 'Examination', 'Score', 'Percentage', 'Submitted At'];
            $scoreExpression = $this->scorePercentageExpression();
            $this->filteredAnalyticsQuery($filters)
                ->leftJoin('departments', 'departments.id', '=', 'classes.department_id')
                ->leftJoin('subjects', 'subjects.id', '=', 'exams.subject_id')
                ->select([
                    'students.id as student_user_id',
                    'students.fname',
                    'students.lname',
                    'students.student_id',
                    'departments.name as department_name',
                    'classes.name as class_name',
                    'subjects.name as subject_name',
                    'exams.title as exam_title',
                    'exam_attempts.score',
                    'exam_attempts.total_score',
                    'exam_attempts.submitted_at',
                ])
                ->selectRaw($scoreExpression.' AS score_percentage')
                ->orderByDesc('exam_attempts.submitted_at')
                ->orderByDesc('exam_attempts.id')
                ->cursor()
                ->each(function (object $attempt) use (&$rows): void {
                    $studentName = trim(($attempt->fname ?? '').' '.($attempt->lname ?? ''));
                    $studentName = $studentName !== ''
                        ? $studentName
                        : ($attempt->student_id ?: 'Student #'.$attempt->student_user_id);

                    $rows[] = [
                        $studentName,
                        $attempt->student_id,
                        $attempt->department_name ?? 'Unassigned department',
                        $attempt->class_name,
                        $attempt->subject_name,
                        $attempt->exam_title,
                        $attempt->score.'/'.$attempt->total_score,
                        $attempt->score_percentage === null ? '' : (int) round((float) $attempt->score_percentage),
                        $attempt->submitted_at ? Carbon::parse($attempt->submitted_at)->format('Y-m-d H:i:s') : '',
                    ];
                });

            return response()->json([
                'filename' => 'admin-dashboard-'.now()->format('Ymd-His').'.xlsx',
                'rows' => $rows,
            ]);
        }

        return response()->streamDownload(function () use ($stats, $filters): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Metric', 'Value']);
            foreach ($stats as $metric => $value) {
                fputcsv($stream, [$metric, $value]);
            }

            fputcsv($stream, []);
            fputcsv($stream, [
                'Student',
                'Student ID',
                'Department',
                'Class',
                'Subject',
                'Examination',
                'Score',
                'Score (%)',
                'Submitted At',
            ]);

            $scoreExpression = $this->scorePercentageExpression();
            $this->filteredAnalyticsQuery($filters)
                ->leftJoin('departments', 'departments.id', '=', 'classes.department_id')
                ->leftJoin('subjects', 'subjects.id', '=', 'exams.subject_id')
                ->select([
                    'students.id as student_user_id',
                    'students.fname',
                    'students.lname',
                    'students.student_id',
                    'departments.name as department_name',
                    'classes.name as class_name',
                    'subjects.name as subject_name',
                    'exams.title as exam_title',
                    'exam_attempts.score',
                    'exam_attempts.total_score',
                    'exam_attempts.submitted_at',
                ])
                ->selectRaw($scoreExpression.' AS score_percentage')
                ->orderByDesc('exam_attempts.submitted_at')
                ->orderByDesc('exam_attempts.id')
                ->cursor()
                ->each(function (object $attempt) use ($stream): void {
                    $studentName = trim(($attempt->fname ?? '').' '.($attempt->lname ?? ''));
                    $studentName = $studentName !== ''
                        ? $studentName
                        : ($attempt->student_id ?: 'Student #'.$attempt->student_user_id);

                    fputcsv($stream, [
                        $studentName,
                        $attempt->student_id,
                        $attempt->department_name ?? 'Unassigned department',
                        $attempt->class_name,
                        $attempt->subject_name,
                        $attempt->exam_title,
                        $attempt->score.'/'.$attempt->total_score,
                        $attempt->score_percentage === null ? '' : round((float) $attempt->score_percentage, 2),
                        $attempt->submitted_at,
                    ]);
                });

            fclose($stream);
        }, 'admin-analytics-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** @return array<string, mixed> */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                ...($request->filled('date_from') ? ['after_or_equal:date_from'] : []),
            ],
            'student' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['submitted', 'score_high', 'score_low'])],
        ]);
    }

    /** @return array<string, int> */
    private function systemStats(): array
    {
        return [
            'users' => User::count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'students' => User::where('role', 'student')->count(),
            'classes' => SchoolClass::count(),
            'exams' => Exam::count(),
            'attempts' => ExamAttempt::count(),
        ];
    }

    private function analyticsSummary(array $filters): object
    {
        $summary = $this->filteredAnalyticsQuery($filters)
            ->selectRaw('COUNT(*) AS attempts_count')
            ->selectRaw('COUNT(DISTINCT exam_attempts.student_id) AS students_count')
            ->selectRaw('COUNT(DISTINCT classes.id) AS classes_count')
            ->selectRaw('AVG('.$this->scorePercentageExpression().') AS average_percentage')
            ->selectRaw('MAX('.$this->scorePercentageExpression().') AS highest_percentage')
            ->selectRaw('MIN('.$this->scorePercentageExpression().') AS lowest_percentage')
            ->first();

        $summary->attempts_count = (int) $summary->attempts_count;
        $summary->students_count = (int) $summary->students_count;
        $summary->classes_count = (int) $summary->classes_count;
        $summary->average_percentage = (float) ($summary->average_percentage ?? 0);
        $summary->highest_percentage = (float) ($summary->highest_percentage ?? 0);
        $summary->lowest_percentage = (float) ($summary->lowest_percentage ?? 0);

        return $summary;
    }

    private function departmentComparisons(array $filters)
    {
        $aggregates = $this->filteredAnalyticsQuery($filters, true)
            ->selectRaw('classes.department_id AS department_id')
            ->selectRaw('COUNT(DISTINCT classes.id) AS classes_count')
            ->selectRaw('COUNT(*) AS attempts_count')
            ->selectRaw('COUNT(DISTINCT exam_attempts.student_id) AS students_count')
            ->selectRaw('AVG('.$this->scorePercentageExpression().') AS average_percentage')
            ->groupBy('classes.department_id')
            ->get()
            ->keyBy(fn (object $row) => $row->department_id ?? 'unassigned');

        $departments = DB::table('departments')
            ->orderBy('name')
            ->get(['id', 'name']);

        $rows = $departments->map(function (object $department) use ($aggregates): object {
            $aggregate = $aggregates->get($department->id);

            return (object) [
                'id' => $department->id,
                'name' => $department->name,
                'classes_count' => (int) ($aggregate->classes_count ?? 0),
                'attempts_count' => (int) ($aggregate->attempts_count ?? 0),
                'students_count' => (int) ($aggregate->students_count ?? 0),
                'average_percentage' => (float) ($aggregate->average_percentage ?? 0),
            ];
        });

        if ($aggregates->has('unassigned')) {
            $aggregate = $aggregates->get('unassigned');
            $rows->push((object) [
                'id' => null,
                'name' => 'Unassigned department',
                'classes_count' => (int) $aggregate->classes_count,
                'attempts_count' => (int) $aggregate->attempts_count,
                'students_count' => (int) $aggregate->students_count,
                'average_percentage' => (float) ($aggregate->average_percentage ?? 0),
            ]);
        }

        return $rows->sortBy([
            ['average_percentage', 'desc'],
            ['name', 'asc'],
        ])->values();
    }

    private function analyticsCharts(array $filters, $departmentComparisons): array
    {
        $classComparisons = $this->filteredAnalyticsQuery($filters)
            ->leftJoin('departments', 'departments.id', '=', 'classes.department_id')
            ->selectRaw('classes.id AS class_id')
            ->selectRaw('classes.name AS class_name')
            ->selectRaw('departments.name AS department_name')
            ->selectRaw('COUNT(*) AS attempts_count')
            ->selectRaw('COUNT(DISTINCT exam_attempts.student_id) AS students_count')
            ->selectRaw('AVG('.$this->scorePercentageExpression().') AS average_percentage')
            ->groupBy('classes.id', 'classes.name', 'departments.name')
            ->orderByDesc('average_percentage')
            ->limit(12)
            ->get();

        $subjectComparisons = $this->filteredAnalyticsQuery($filters)
            ->join('subjects', 'subjects.id', '=', 'exams.subject_id')
            ->selectRaw('subjects.id AS subject_id')
            ->selectRaw('subjects.name AS subject_name')
            ->selectRaw('COUNT(*) AS attempts_count')
            ->selectRaw('AVG('.$this->scorePercentageExpression().') AS average_percentage')
            ->groupBy('subjects.id', 'subjects.name')
            ->orderByDesc('average_percentage')
            ->limit(12)
            ->get();

        $scoreDistribution = $this->scoreDistribution($filters);
        $monthlyTrend = $this->monthlyTrend($filters);

        return [
            'departments' => [
                'labels' => $departmentComparisons->pluck('name')->all(),
                'averages' => $departmentComparisons->pluck('average_percentage')->map(fn ($value): float => round((float) $value, 1))->all(),
                'students' => $departmentComparisons->pluck('students_count')->all(),
                'attempts' => $departmentComparisons->pluck('attempts_count')->all(),
            ],
            'classes' => [
                'labels' => $classComparisons->map(fn (object $class): string => $class->department_name
                    ? $class->class_name.' · '.$class->department_name
                    : $class->class_name)->all(),
                'averages' => $classComparisons->pluck('average_percentage')->map(fn ($value): float => round((float) $value, 1))->all(),
            ],
            'subjects' => [
                'labels' => $subjectComparisons->pluck('subject_name')->all(),
                'averages' => $subjectComparisons->pluck('average_percentage')->map(fn ($value): float => round((float) $value, 1))->all(),
            ],
            'distribution' => $scoreDistribution,
            'trend' => $monthlyTrend,
        ];
    }

    /** @param array<string, array<string, array<int, string|int|float>>> $charts
     * @return array<int, array{title: string, description: string, labels: array<int, string>, datasets: array<int, array{label: string, values: array<int, int|float>, unit: string}>, rows: array<int, array{category: string, metric: string, value: int|float, unit: string}>}>
     */
    private function chartReportData(array $charts): array
    {
        $reportCharts = [
            [
                'title' => 'Average score by department',
                'description' => 'Normalized score averages across all departments.',
                'labels' => $charts['departments']['labels'],
                'datasets' => [['label' => 'Average score', 'values' => $charts['departments']['averages'], 'unit' => '%']],
            ],
            [
                'title' => 'Students and attempts by department',
                'description' => 'Unique students and completed attempts for each department.',
                'labels' => $charts['departments']['labels'],
                'datasets' => [
                    ['label' => 'Students', 'values' => $charts['departments']['students'], 'unit' => ''],
                    ['label' => 'Completed attempts', 'values' => $charts['departments']['attempts'], 'unit' => ''],
                ],
            ],
            [
                'title' => 'Average score by class',
                'description' => 'Top 12 classes by average score in the selected scope.',
                'labels' => $charts['classes']['labels'],
                'datasets' => [['label' => 'Average score', 'values' => $charts['classes']['averages'], 'unit' => '%']],
            ],
            [
                'title' => 'Average score by subject',
                'description' => 'Subject averages within the selected scope.',
                'labels' => $charts['subjects']['labels'],
                'datasets' => [['label' => 'Average score', 'values' => $charts['subjects']['averages'], 'unit' => '%']],
            ],
            [
                'title' => 'Score distribution',
                'description' => 'Completed attempts in each score band.',
                'labels' => $charts['distribution']['labels'],
                'datasets' => [['label' => 'Completed attempts', 'values' => $charts['distribution']['values'], 'unit' => '']],
            ],
            [
                'title' => 'Monthly score trend',
                'description' => 'Average normalized score for each submission month.',
                'labels' => $charts['trend']['labels'],
                'datasets' => [['label' => 'Average score', 'values' => $charts['trend']['averages'], 'unit' => '%']],
            ],
        ];

        foreach ($reportCharts as &$chart) {
            $chart['rows'] = [];

            foreach ($chart['datasets'] as $dataset) {
                foreach ($chart['labels'] as $index => $label) {
                    if (array_key_exists($index, $dataset['values'])) {
                        $chart['rows'][] = [
                            'category' => $label,
                            'metric' => $dataset['label'],
                            'value' => $dataset['values'][$index],
                            'unit' => $dataset['unit'],
                        ];
                    }
                }
            }
        }
        unset($chart);

        return $reportCharts;
    }

    private function scoreDistribution(array $filters): array
    {
        $percentage = $this->scorePercentageExpression();
        $counts = $this->filteredAnalyticsQuery($filters)
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' < 50 THEN 1 END) AS under_50')
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' >= 50 AND '.$percentage.' < 60 THEN 1 END) AS from_50_to_59')
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' >= 60 AND '.$percentage.' < 70 THEN 1 END) AS from_60_to_69')
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' >= 70 AND '.$percentage.' < 80 THEN 1 END) AS from_70_to_79')
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' >= 80 AND '.$percentage.' < 90 THEN 1 END) AS from_80_to_89')
            ->selectRaw('COUNT(CASE WHEN '.$percentage.' >= 90 THEN 1 END) AS from_90_up')
            ->first();

        return [
            'labels' => ['Below 50%', '50–59%', '60–69%', '70–79%', '80–89%', '90–100%'],
            'values' => [
                (int) $counts->under_50,
                (int) $counts->from_50_to_59,
                (int) $counts->from_60_to_69,
                (int) $counts->from_70_to_79,
                (int) $counts->from_80_to_89,
                (int) $counts->from_90_up,
            ],
        ];
    }

    private function monthlyTrend(array $filters): array
    {
        $end = isset($filters['date_to'])
            ? Carbon::parse($filters['date_to'])->endOfDay()
            : now()->endOfDay();
        $start = isset($filters['date_from'])
            ? Carbon::parse($filters['date_from'])->startOfMonth()
            : $end->copy()->subMonths(11)->startOfMonth();

        $monthExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', exam_attempts.submitted_at)",
            'pgsql' => "TO_CHAR(exam_attempts.submitted_at, 'YYYY-MM')",
            default => "DATE_FORMAT(exam_attempts.submitted_at, '%Y-%m')",
        };

        $monthlyScores = $this->filteredAnalyticsQuery($filters)
            ->where('exam_attempts.submitted_at', '>=', $start)
            ->where('exam_attempts.submitted_at', '<=', $end)
            ->selectRaw($monthExpression.' AS month_key')
            ->selectRaw('AVG('.$this->scorePercentageExpression().') AS average_percentage')
            ->groupByRaw($monthExpression)
            ->orderBy('month_key')
            ->get()
            ->keyBy('month_key');

        $labels = [];
        $averages = [];
        $month = $start->copy()->startOfMonth();

        while ($month->lte($end)) {
            $monthKey = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $averages[] = round((float) ($monthlyScores->get($monthKey)?->average_percentage ?? 0), 1);
            $month->addMonth();
        }

        return ['labels' => $labels, 'averages' => $averages];
    }

    private function studentAttempts(array $filters): LengthAwarePaginator
    {
        $query = ExamAttempt::query()
            ->with([
                'student:id,fname,lname,student_id',
                'exam:id,title,subject_id,class_id',
                'exam.class:id,name,department_id',
                'exam.subject:id,name',
            ])
            ->where('status', 'completed')
            ->whereHas('exam', function ($query) use ($filters): void {
                if (! empty($filters['subject_id'])) {
                    $query->where('subject_id', $filters['subject_id']);
                }

                if (! empty($filters['class_id'])) {
                    $query->where('class_id', $filters['class_id']);
                }

                $query->whereHas('class', function ($query) use ($filters): void {
                    if (! empty($filters['department_id'])) {
                        $query->where('department_id', $filters['department_id']);
                    }
                });
            });

        if (! empty($filters['date_from'])) {
            $query->where('submitted_at', '>=', Carbon::parse($filters['date_from'])->startOfDay());
        }

        if (! empty($filters['date_to'])) {
            $query->where('submitted_at', '<=', Carbon::parse($filters['date_to'])->endOfDay());
        }

        if (! empty($filters['student'])) {
            $search = '%'.$filters['student'].'%';
            $query->whereHas('student', function ($query) use ($search): void {
                $query->where('fname', 'like', $search)
                    ->orWhere('lname', 'like', $search)
                    ->orWhere('student_id', 'like', $search);
            });
        }

        if (($filters['sort'] ?? 'submitted') === 'score_high') {
            $query->orderByRaw('(exam_attempts.score * 1.0 / NULLIF(exam_attempts.total_score, 0)) DESC');
        } elseif (($filters['sort'] ?? 'submitted') === 'score_low') {
            $query->orderByRaw('(exam_attempts.score * 1.0 / NULLIF(exam_attempts.total_score, 0)) ASC');
        } else {
            $query->orderByDesc('submitted_at');
        }

        return $query->orderByDesc('id')->paginate(15)->withQueryString();
    }

    private function filteredAnalyticsQuery(array $filters, bool $ignoreDepartment = false): QueryBuilder
    {
        $query = DB::table('exam_attempts')
            ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
            ->join('classes', 'classes.id', '=', 'exams.class_id')
            ->join('users as students', 'students.id', '=', 'exam_attempts.student_id')
            ->where('exam_attempts.status', 'completed');

        if (! $ignoreDepartment && ! empty($filters['department_id'])) {
            $query->where('classes.department_id', $filters['department_id']);
        }

        if (! empty($filters['class_id'])) {
            $query->where('classes.id', $filters['class_id']);
        }

        if (! empty($filters['subject_id'])) {
            $query->where('exams.subject_id', $filters['subject_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->where('exam_attempts.submitted_at', '>=', Carbon::parse($filters['date_from'])->startOfDay());
        }

        if (! empty($filters['date_to'])) {
            $query->where('exam_attempts.submitted_at', '<=', Carbon::parse($filters['date_to'])->endOfDay());
        }

        if (! empty($filters['student'])) {
            $search = '%'.$filters['student'].'%';
            $query->where(function (QueryBuilder $query) use ($search): void {
                $query->where('students.fname', 'like', $search)
                    ->orWhere('students.lname', 'like', $search)
                    ->orWhere('students.student_id', 'like', $search);
            });
        }

        return $query;
    }

    private function scorePercentageExpression(): string
    {
        return 'CASE WHEN exam_attempts.total_score > 0 AND exam_attempts.score IS NOT NULL '
            .'THEN (exam_attempts.score * 100.0 / exam_attempts.total_score) END';
    }
}
