<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AiInsight;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Prediction;
use App\Models\SchoolClass;
use App\Models\StudentAnalytics;
use App\Services\ActivityLogger;
use App\Services\ExamAnalyticsService;
use App\Services\GeminiService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $teacherId = $request->user()->getKey();

        $teacherDepartments = DB::table('departments as departments')
            ->join('department_teacher as assignments', 'assignments.department_id', '=', 'departments.id')
            ->where('assignments.teacher_id', $teacherId)
            ->orderBy('departments.name')
            ->get(['departments.id', 'departments.name']);

        $departmentIds = $teacherDepartments->pluck('id');

        $teacherClassIds = SchoolClass::query()
            ->where(function (Builder $query) use ($teacherId) {
                $query->where('created_by', $teacherId)
                    ->orWhereHas('classSubjects', function (Builder $query) use ($teacherId) {
                        $query->where('teacher_id', $teacherId);
                    })
                    ->orWhereHas('exams', function (Builder $query) use ($teacherId) {
                        $query->where('created_by', $teacherId);
                    });
            })
            ->pluck('id');

        $departmentClassIds = SchoolClass::query()
            ->whereIn('department_id', $departmentIds)
            ->pluck('id');

        $accessibleClassIds = $teacherClassIds
            ->merge($departmentClassIds)
            ->unique()
            ->values();

        $availableClasses = SchoolClass::query()
            ->whereIn('id', $accessibleClassIds)
            ->orderBy('name')
            ->get(['id', 'name']);

        $validated = $request->validate([
            'scope' => ['nullable', Rule::in(['all', 'department', 'class'])],
            'class_id' => [
                'nullable',
                'integer',
                Rule::in($accessibleClassIds->all()),
                'required_if:scope,class',
            ],
        ]);

        $selectedScope = $validated['scope'] ?? 'all';
        $selectedClassId = isset($validated['class_id'])
            ? (int) $validated['class_id']
            : null;

        $examQuery = Exam::query();

        if ($selectedScope === 'all') {
            $examQuery->where(function (Builder $query) use ($teacherId, $teacherClassIds) {
                $query->where('created_by', $teacherId)
                    ->orWhereIn('class_id', $teacherClassIds);
            });
        } elseif ($selectedScope === 'department') {
            $examQuery->whereIn('class_id', $departmentClassIds);
        } else {
            $examQuery->where('class_id', $selectedClassId);
        }

        $examIds = $examQuery->pluck('id');

        $scopeLabel = match ($selectedScope) {
            'department' => 'All classes in your assigned departments',
            'class' => 'One class: '.$availableClasses->firstWhere('id', $selectedClassId)?->name,
            default => 'All your classes',
        };

        // Completed attempts from teacher's exams
        $attempts = ExamAttempt::with([
            'student',
            'exam.subject',
        ])
            ->whereIn('exam_id', $examIds)
            ->where('status', 'completed')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Basic Statistics
        |--------------------------------------------------------------------------
        */

        $totalAttempts = $attempts->count();

        $percentages = $attempts->map(function ($attempt) {
            if (($attempt->total_score ?? 0) <= 0) {
                return 0;
            }

            return (($attempt->score ?? 0)
                / $attempt->total_score) * 100;
        });

        $averageScore = $percentages->isNotEmpty()
            ? round($percentages->average(), 2)
            : 0;

        $highestScore = $percentages->isNotEmpty()
            ? round($percentages->max(), 2)
            : 0;

        $lowestScore = $percentages->isNotEmpty()
            ? round($percentages->min(), 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Pass / Fail
        |--------------------------------------------------------------------------
        */

        $passed = $attempts->filter(function ($attempt) {
            return ($attempt->score ?? 0)
                >= ($attempt->exam->passing_score ?? 0);
        })->count();

        $failed = $totalAttempts - $passed;

        $passRate = $totalAttempts > 0
            ? round(($passed / $totalAttempts) * 100, 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Student Rankings
        |--------------------------------------------------------------------------
        */

        $studentRankings = $attempts
            ->groupBy('student_id')
            ->map(function ($studentAttempts) {

                $student = $studentAttempts->first()->student;

                $scores = $studentAttempts->map(function ($attempt) {
                    if (($attempt->total_score ?? 0) <= 0) {
                        return 0;
                    }

                    return (($attempt->score ?? 0)
                        / $attempt->total_score) * 100;
                });

                return [
                    'student' => $student,
                    'average' => round($scores->average(), 2),
                    'attempts' => $studentAttempts->count(),
                    'score_history' => $studentAttempts
                        ->sortBy('submitted_at')
                        ->map(function ($attempt) {
                            $percentage = ($attempt->total_score ?? 0) > 0
                                ? (($attempt->score ?? 0) / $attempt->total_score) * 100
                                : 0;

                            return [
                                'exam' => $attempt->exam?->title ?? 'Exam unavailable',
                                'percentage' => round($percentage, 2),
                            ];
                        })
                        ->values()
                        ->all(),
                ];
            })
            ->sortByDesc('average')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Student Trends
        |--------------------------------------------------------------------------
        */

        $improvingStudents = StudentAnalytics::with('student')
            ->whereIn(
                'student_id',
                $attempts->pluck('student_id')->unique()
            )
            ->where('improvement_rate', '>', 0)
            ->orderByDesc('improvement_rate')
            ->get();

        $decliningStudents = StudentAnalytics::with('student')
            ->whereIn(
                'student_id',
                $attempts->pluck('student_id')->unique()
            )
            ->where('improvement_rate', '<', 0)
            ->orderBy('improvement_rate')
            ->get();

        $examPerformance = $attempts
            ->groupBy('exam_id')
            ->map(function ($examAttempts) {
                $exam = $examAttempts->first()->exam;
                $scores = $examAttempts->map(function ($attempt) {
                    if (($attempt->total_score ?? 0) <= 0) {
                        return 0;
                    }

                    return round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2);
                });

                return [
                    'label' => $exam?->title ?? 'Untitled Exam',
                    'average' => round((float) $scores->average(), 2),
                    'highest' => round((float) $scores->max(), 2),
                    'lowest' => round((float) $scores->min(), 2),
                ];
            })
            ->values();

        return view('teacher.analytics.index', compact(
            'totalAttempts',
            'averageScore',
            'highestScore',
            'lowestScore',
            'passed',
            'failed',
            'passRate',
            'studentRankings',
            'improvingStudents',
            'decliningStudents',
            'examPerformance',
            'availableClasses',
            'selectedScope',
            'selectedClassId',
            'scopeLabel',
            'teacherDepartments'
        ));
    }

    public function exam(
        Exam $exam,
        ExamAnalyticsService $analyticsService
    ) {
        if ($exam->created_by !== auth()->id()) {
            abort(403);
        }

        $exam->load([
            'subject',
            'class',
        ]);

        $analytics = $analyticsService->analyze($exam);

        return view(
            'teacher.analytics.exam',
            compact('exam', 'analytics')
        );
    }

    public function predictions()
    {
        $teacherId = auth()->id();

        /*
    |--------------------------------------------------------------------------
    | Students who have completed this teacher's exams
    |--------------------------------------------------------------------------
    */

        $studentIds = ExamAttempt::whereHas(
            'exam',
            function ($query) use ($teacherId) {
                $query->where('created_by', $teacherId);
            }
        )
            ->where('status', 'completed')
            ->pluck('student_id')
            ->unique();

        /*
    |--------------------------------------------------------------------------
    | Overall predictions
    |--------------------------------------------------------------------------
    */

        $predictions = Prediction::with('student')
            ->whereIn('student_id', $studentIds)
            ->whereNull('subject_id')
            ->orderByDesc('predicted_score')
            ->get();

        /*
    |--------------------------------------------------------------------------
    | Likely Achievers
    |--------------------------------------------------------------------------
    */

        $achievers = $predictions
            ->filter(function ($prediction) {
                return $prediction->predicted_score >= 90;
            })
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Potential Achievers
    |--------------------------------------------------------------------------
    */

        $potentialAchievers = $predictions
            ->filter(function ($prediction) {
                return $prediction->predicted_score >= 80
                    && $prediction->predicted_score < 90;
            })
            ->values();

        /*
    |--------------------------------------------------------------------------
    | At-Risk Students
    |--------------------------------------------------------------------------
    */

        $atRiskStudents = $predictions
            ->filter(function ($prediction) {
                return in_array(
                    $prediction->risk_level,
                    ['High', 'Moderate']
                );
            })
            ->sortBy('predicted_score')
            ->values();

        return view(
            'teacher.analytics.predictions',
            compact(
                'predictions',
                'achievers',
                'potentialAchievers',
                'atRiskStudents'
            )
        );
    }

    public function generateAiInsight(
        Exam $exam,
        ExamAnalyticsService $analyticsService,
        GeminiService $geminiService
    ) {
        /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    */

        if ($exam->created_by !== auth()->id()) {
            abort(403);
        }

        $exam->load([
            'subject',
            'class',
        ]);

        /*
    |--------------------------------------------------------------------------
    | Check for existing saved insight
    |--------------------------------------------------------------------------
    */

        $existingInsight = AiInsight::where(
            'exam_id',
            $exam->id
        )
            ->where('type', 'teacher_exam')
            ->latest('generated_at')
            ->first();

        $analytics = $analyticsService->analyze($exam);

        $latestSubmission = ExamAttempt::where('exam_id', $exam->id)
            ->where('status', 'completed')
            ->max('submitted_at');

        $currentAnalyticsHash = hash(
            'sha256',
            json_encode($analytics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $insightIsStale = $existingInsight && (
            $existingInsight->generated_at === null
            || ! $existingInsight->analytics_hash
            || ! hash_equals((string) $existingInsight->analytics_hash, $currentAnalyticsHash)
            || (
                $latestSubmission
                && $existingInsight->generated_at
                    ->lt(Carbon::parse($latestSubmission))
            )
        );

        if ($existingInsight && ! $insightIsStale) {
            return view(
                'teacher.analytics.ai-insight',
                [
                    'exam' => $exam,
                    'analytics' => $analytics,
                    'aiInsight' => $existingInsight,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Calculate authoritative AI-Q analytics
    |--------------------------------------------------------------------------
    */

        $analytics = $analyticsService->analyze($exam);

        if (($analytics['total_attempts'] ?? 0) <= 0) {

            return back()->with(
                'error',
                'AI-Q needs at least one completed examination response before generating an AI insight.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | Generate Gemini analysis
    |--------------------------------------------------------------------------
    */

        try {

            $generated = $geminiService->generateExamInsight(
                $exam,
                $analytics
            );

            /*
        |--------------------------------------------------------------------------
        | Save Gemini result
        |--------------------------------------------------------------------------
        */

            $aiInsight = AiInsight::create([
                'exam_id' => $exam->id,

                'generated_by' => auth()->id(),

                'type' => 'teacher_exam',

                'performance_summary' => $generated['performance_summary'],

                'key_findings' => $generated['key_findings'],

                'recommended_actions' => $generated['recommended_actions'],

                'model' => config('services.gemini.model'),

                'analytics_snapshot' => $analytics,
                'analytics_hash' => hash('sha256', json_encode($analytics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                'results_updated_at' => isset($latestSubmission) && $latestSubmission ? Carbon::parse($latestSubmission) : now(),

                'generated_at' => now(),
            ]);

            return view(
                'teacher.analytics.ai-insight',
                compact(
                    'exam',
                    'analytics',
                    'aiInsight'
                )
            );
        } catch (Throwable $exception) {

            report($exception);

            return back()->with(
                'error',
                'AI-Q could not generate the AI insight right now. Your examination analytics are still available.'
            );
        }
    }

    public function regenerateAiInsight(
        Exam $exam,
        ExamAnalyticsService $analyticsService,
        GeminiService $geminiService
    ) {
        if ($exam->created_by !== auth()->id()) {
            abort(403);
        }

        $exam->load([
            'subject',
            'class',
        ]);

        $analytics = $analyticsService->analyze($exam);

        if (($analytics['total_attempts'] ?? 0) <= 0) {

            return back()->with(
                'error',
                'AI-Q needs completed examination responses before regenerating an AI insight.'
            );
        }

        try {

            $generated = $geminiService->generateExamInsight(
                $exam,
                $analytics
            );

            $latestSubmission = ExamAttempt::where('exam_id', $exam->id)
                ->where('status', 'completed')
                ->max('submitted_at');

            $aiInsight = AiInsight::create([
                'exam_id' => $exam->id,
                'generated_by' => auth()->id(),
                'type' => 'teacher_exam',

                'performance_summary' => $generated['performance_summary'],

                'key_findings' => $generated['key_findings'],

                'recommended_actions' => $generated['recommended_actions'],

                'model' => config('services.gemini.model'),

                'analytics_snapshot' => $analytics,
                'analytics_hash' => hash('sha256', json_encode($analytics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
                'results_updated_at' => $latestSubmission ? Carbon::parse($latestSubmission) : now(),

                'generated_at' => now(),
            ]);

            return view(
                'teacher.analytics.ai-insight',
                compact(
                    'exam',
                    'analytics',
                    'aiInsight'
                )
            );
        } catch (\RuntimeException $exception) {

            report($exception);

            return back()->with(
                'error',
                $exception->getMessage()
            );
        } catch (Throwable $exception) {

            report($exception);

            return back()->with(
                'error',
                'AI-Q could not generate the AI insight right now.'
            );
        }
    }

    public function export(Request $request)
    {
        app(ActivityLogger::class)->log(
            'report.analytics_exported',
            'Teacher exported analytics report.'
        );
        $teacherId = auth()->id();

        $attempts = ExamAttempt::with(['student', 'exam.subject'])
            ->where('status', 'completed')
            ->whereHas('exam', function ($query) use ($teacherId): void {
                $query->where('created_by', $teacherId);
            })
            ->latest('submitted_at')
            ->get();

        $format = $request->validate([
            'format' => ['nullable', Rule::in(['csv', 'pdf'])],
        ])['format'] ?? 'csv';

        $filename = 'teacher-analytics-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            $html = view('reports.teacher-analytics', compact('attempts'))->render();
            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($attempts): void {
            $stream = fopen('php://output', 'w');

            fputcsv($stream, [
                'Student',
                'Email',
                'Exam',
                'Subject',
                'Score',
                'Total Score',
                'Percentage',
                'Pass Status',
                'Submitted At',
            ]);

            foreach ($attempts as $attempt) {
                $percentage = ($attempt->total_score ?? 0) > 0
                    ? round(($attempt->score / $attempt->total_score) * 100, 2)
                    : 0;

                fputcsv($stream, [
                    trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')),
                    $attempt->student?->email,
                    $attempt->exam?->title,
                    $attempt->exam?->subject?->name,
                    $attempt->score,
                    $attempt->total_score,
                    $percentage,
                    ($attempt->score ?? 0) >= ($attempt->exam?->passing_score ?? PHP_INT_MAX)
                        ? 'Passed'
                        : 'Failed',
                    $attempt->submitted_at,
                ]);
            }

            fclose($stream);
        }, $filename.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExam(Exam $exam)
    {
        abort_unless((int) $exam->created_by === (int) auth()->id(), 403);

        $attempts = ExamAttempt::with(['student', 'exam.subject'])
            ->where('exam_id', $exam->id)
            ->where('status', 'completed')
            ->latest('submitted_at')
            ->get();

        ActivityLogger::class;
        app(ActivityLogger::class)->log('report.exam_exported', 'Teacher exported an exam report.', $exam);

        $format = request()->string('format')->toString() === 'pdf' ? 'pdf' : 'csv';
        $filename = 'exam-report-'.$exam->exam_code.'-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            $html = view('reports.exam', compact('exam', 'attempts'))->render();
            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($attempts, $exam): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Student', 'Account ID', 'Score', 'Total', 'Percentage', 'Status', 'Submitted At']);
            foreach ($attempts as $attempt) {
                $percentage = ($attempt->total_score ?? 0) > 0
                    ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                    : 0;
                fputcsv($stream, [
                    trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')),
                    $attempt->student?->student_id,
                    $attempt->score,
                    $attempt->total_score,
                    $percentage,
                    ($attempt->score ?? 0) >= ($exam->passing_score ?? PHP_INT_MAX) ? 'Passed' : 'Failed',
                    $attempt->submitted_at,
                ]);
            }
            fclose($stream);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportClass(SchoolClass $class)
    {
        abort_unless((int) $class->created_by === (int) auth()->id(), 403);

        $class->load(['students', 'exams.subject']);
        $examIds = $class->exams->pluck('id');
        $attempts = ExamAttempt::with(['student', 'exam.subject'])
            ->whereIn('exam_id', $examIds)
            ->where('status', 'completed')
            ->latest('submitted_at')
            ->get();

        app(ActivityLogger::class)->log('report.class_exported', 'Teacher exported a class report.', $class);

        $format = request()->string('format')->toString() === 'pdf' ? 'pdf' : 'csv';
        $filename = 'class-report-'.$class->class_code.'-'.now()->format('Ymd-His');

        if ($format === 'pdf') {
            $html = view('reports.class', compact('class', 'attempts'))->render();
            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($attempts): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Student', 'Account ID', 'Exam', 'Score', 'Total', 'Percentage', 'Status', 'Submitted At']);
            foreach ($attempts as $attempt) {
                $percentage = ($attempt->total_score ?? 0) > 0
                    ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                    : 0;
                fputcsv($stream, [
                    trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')),
                    $attempt->student?->student_id,
                    $attempt->exam?->title,
                    $attempt->score,
                    $attempt->total_score,
                    $percentage,
                    ($attempt->score ?? 0) >= ($attempt->exam?->passing_score ?? PHP_INT_MAX) ? 'Passed' : 'Failed',
                    $attempt->submitted_at,
                ]);
            }
            fclose($stream);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPredictions()
    {
        app(ActivityLogger::class)->log(
            'report.predictions_exported',
            'Teacher exported performance predictions.'
        );
        $teacherId = auth()->id();

        $studentIds = ExamAttempt::where('status', 'completed')
            ->whereHas('exam', function ($query) use ($teacherId): void {
                $query->where('created_by', $teacherId);
            })
            ->pluck('student_id')
            ->unique();

        return response()->streamDownload(function () use ($studentIds): void {
            $stream = fopen('php://output', 'w');

            fputcsv($stream, [
                'Student',
                'Email',
                'Predicted Score',
                'Predicted Level',
                'Risk Level',
                'Confidence',
                'Reason',
            ]);

            Prediction::with('student')
                ->whereIn('student_id', $studentIds)
                ->whereNull('subject_id')
                ->orderByDesc('predicted_score')
                ->chunk(500, function ($predictions) use ($stream): void {
                    foreach ($predictions as $prediction) {
                        fputcsv($stream, [
                            trim(($prediction->student?->fname ?? '').' '.($prediction->student?->lname ?? '')),
                            $prediction->student?->email,
                            $prediction->predicted_score,
                            $prediction->predicted_level,
                            $prediction->risk_level,
                            $prediction->confidence_level,
                            $prediction->reason,
                        ]);
                    }
                });

            fclose($stream);
        }, 'performance-predictions-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
