<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $teacherId = auth()->id();
        $teacherDepartments = DB::table('departments as departments')
            ->join('department_teacher as assignments', 'assignments.department_id', '=', 'departments.id')
            ->where('assignments.teacher_id', $teacherId)
            ->orderBy('departments.name')
            ->pluck('departments.name');

        // Total exams created by this teacher
        $totalExams = Exam::where('created_by', $teacherId)->count();

        // Total questions belonging to this teacher's exams
        $totalQuestions = Question::whereHas('exam', function ($query) use ($teacherId) {
            $query->where('created_by', $teacherId);
        })->count();

        // Total student attempts on this teacher's exams
        $totalAttempts = ExamAttempt::whereHas('exam', function ($query) use ($teacherId) {
            $query->where('created_by', $teacherId);
        })->count();

        // Average score of completed attempts
        $averageScore = ExamAttempt::whereHas('exam', function ($query) use ($teacherId) {
            $query->where('created_by', $teacherId);
        })
            ->where('status', 'completed')
            ->avg('score');

        $publishedExams = Exam::where('created_by', $teacherId)->where('status', 'published')->count();
        $draftExams = Exam::where('created_by', $teacherId)->where('status', 'draft')->count();
        $completedAttempts = ExamAttempt::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))
            ->where('status', 'completed')
            ->count();
        $attemptAverage = ExamAttempt::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))
            ->where('status', 'completed')
            ->avg('score');
        $closedExams = Exam::where('created_by', $teacherId)->where('status', 'closed')->count();
        $uniqueStudents = ExamAttempt::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))
            ->distinct('student_id')
            ->count('student_id');
        $teacherCompletedAttempts = ExamAttempt::with('exam')
            ->whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))
            ->where('status', 'completed')
            ->get();
        $passedAttempts = $teacherCompletedAttempts
            ->filter(fn (ExamAttempt $attempt): bool => ($attempt->exam?->passing_score ?? 0) > 0
                && (float) $attempt->score >= (float) $attempt->exam->passing_score)
            ->count();
        $passRate = $teacherCompletedAttempts->isNotEmpty()
            ? round(($passedAttempts / $teacherCompletedAttempts->count()) * 100, 1)
            : 0;

        return view('teacher.dashboard', compact(
            'totalExams',
            'totalQuestions',
            'totalAttempts',
            'averageScore',
            'teacherDepartments',
            'publishedExams',
            'draftExams',
            'completedAttempts',
            'attemptAverage',
            'closedExams',
            'uniqueStudents',
            'passRate'
        ));
    }

    public function export(Request $request)
    {
        $format = $request->validate([
            'format' => ['nullable', Rule::in(['pdf', 'xlsx'])],
        ])['format'] ?? 'pdf';

        $teacherId = auth()->id();
        $teacherDepartments = DB::table('departments as departments')
            ->join('department_teacher as assignments', 'assignments.department_id', '=', 'departments.id')
            ->where('assignments.teacher_id', $teacherId)
            ->orderBy('departments.name')
            ->pluck('departments.name');

        $completedAttempts = ExamAttempt::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))
            ->where('status', 'completed');

        $stats = [
            'Exams Created' => Exam::where('created_by', $teacherId)->count(),
            'Published Exams' => Exam::where('created_by', $teacherId)->where('status', 'published')->count(),
            'Draft Exams' => Exam::where('created_by', $teacherId)->where('status', 'draft')->count(),
            'Questions' => Question::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))->count(),
            'Student Attempts' => ExamAttempt::whereHas('exam', fn ($query) => $query->where('created_by', $teacherId))->count(),
            'Completed Attempts' => (clone $completedAttempts)->count(),
            'Average Score (%)' => (int) round((float) ((clone $completedAttempts)->avg('score') ?? 0)),
            'Departments' => $teacherDepartments->implode(', ') ?: 'Unassigned',
        ];

        $examRows = [['Exam', 'Status', 'Questions', 'Attempts', 'Completed Attempts']];
        Exam::where('created_by', $teacherId)
            ->withCount(['questions', 'attempts', 'attempts as completed_attempts_count' => fn ($query) => $query->where('status', 'completed')])
            ->latest()
            ->get()
            ->each(function (Exam $exam) use (&$examRows): void {
                $examRows[] = [
                    $exam->title,
                    ucfirst($exam->status),
                    $exam->questions_count,
                    $exam->attempts_count,
                    $exam->completed_attempts_count,
                ];
            });

        if ($format === 'xlsx') {
            $rows = [
                ['Metric', 'Value'],
                ...collect($stats)->map(fn ($value, $metric) => [$metric, $value])->values()->all(),
                [],
                ...$examRows,
            ];

            return response()->json([
                'filename' => 'teacher-dashboard-'.now()->format('Ymd-His').'.xlsx',
                'rows' => $rows,
            ]);
        }

        $html = view('reports.dashboard', [
            'title' => 'Teacher Dashboard Report',
            'subtitle' => trim((auth()->user()->fname ?? '').' '.(auth()->user()->lname ?? '')) ?: 'Teacher',
            'stats' => $stats,
            'tableHeaders' => array_shift($examRows),
            'tableRows' => $examRows,
        ])->render();

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="teacher-dashboard-'.now()->format('Ymd-His').'.pdf"',
        ]);
    }
}
