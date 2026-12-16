<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicReadiness;
use App\Models\ExamAttempt;
use App\Models\Prediction;
use App\Models\Recommendation;
use App\Models\StudentAnalytics;
use App\Services\StudentPerformanceService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(StudentPerformanceService $performanceService)
    {
        $studentId = auth()->id();
        $studentDepartments = DB::table('class_enrollments as enrollments')
            ->join('classes as classes', 'classes.id', '=', 'enrollments.class_id')
            ->join('departments as departments', 'departments.id', '=', 'classes.department_id')
            ->where('enrollments.student_id', $studentId)
            ->orderBy('departments.name')
            ->distinct()
            ->pluck('departments.name');

        $attempts = ExamAttempt::with('exam')
            ->where('student_id', $studentId)
            ->where('status', 'completed')
            ->whereHas('exam', fn ($query) => $query->availableToStudent(auth()->user()))
            ->latest('submitted_at')
            ->get();

        $analytics = StudentAnalytics::where(
            'student_id',
            $studentId
        )->first();

        $latestRecommendation =
            Recommendation::where(
                'student_id',
                $studentId
            )
                ->with('subject')
                ->latest()
                ->first();

        $performance =
            $performanceService
                ->getStudentPerformance(
                    $studentId
                );

        $prediction = Prediction::where(
            'student_id',
            auth()->id()
        )
            ->whereNull('subject_id')
            ->latest('updated_at')
            ->first();

        $readiness = AcademicReadiness::where(
            'student_id',
            auth()->id()
        )->first();

        $leaderboard = StudentAnalytics::with('student')
            ->whereHas('student', fn ($query) => $query->where('role', 'student'))
            ->orderByDesc('average_score')
            ->orderBy('rank_position')
            ->limit(10)
            ->get();

        return view(
            'student.dashboard',
            compact(
                'attempts',
                'analytics',
                'latestRecommendation',
                'performance',
                'prediction',
                'readiness',
                'leaderboard',
                'studentDepartments'
            )
        );
    }

    public function history(Request $request)
    {
        $attempts = ExamAttempt::with('exam.subject')
            ->where('student_id', auth()->id())
            ->where('status', 'completed')
            ->when($request->filled('date_from'), fn ($query) => $query->where('submitted_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->where('submitted_at', '<=', $request->input('date_to')))
            ->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        return view('student.exam-history', compact('attempts'));
    }

    public function export(Request $request)
    {
        $format = $request->validate([
            'format' => ['nullable', Rule::in(['csv', 'pdf', 'xlsx'])],
        ])['format'] ?? 'csv';

        $attemptQuery = ExamAttempt::with('exam.subject')
            ->where('student_id', auth()->id())
            ->where('status', 'completed')
            ->when($request->filled('date_from'), fn ($query) => $query->where('submitted_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->where('submitted_at', '<=', $request->input('date_to')))
            ->latest('submitted_at');

        $attempts = (clone $attemptQuery)->get();
        $rows = [['Exam', 'Subject', 'Score', 'Total Score', 'Percentage', 'Status', 'Submitted At']];

        foreach ($attempts as $attempt) {
            $percentage = ($attempt->total_score ?? 0) > 0
                ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                : 0;
            $passed = ($attempt->score ?? 0) >= ($attempt->exam?->passing_score ?? PHP_INT_MAX);
            $rows[] = [
                $attempt->exam?->title,
                $attempt->exam?->subject?->name,
                $attempt->score,
                $attempt->total_score,
                $percentage,
                $passed ? 'Passed' : 'Failed',
                $attempt->submitted_at?->format('Y-m-d H:i:s') ?? '',
            ];
        }

        if ($format === 'xlsx') {
            $analytics = StudentAnalytics::where('student_id', auth()->id())->first();
            $prediction = Prediction::where('student_id', auth()->id())
                ->whereNull('subject_id')
                ->latest('updated_at')
                ->first();
            $readiness = AcademicReadiness::where('student_id', auth()->id())->first();
            $recommendation = Recommendation::where('student_id', auth()->id())
                ->with('subject')
                ->latest()
                ->first();

            $stats = [
                'Completed Exams' => $attempts->count(),
                'Average Score (%)' => (int) round((float) ($analytics?->average_score ?? 0)),
                'Improvement Rate (%)' => (int) round((float) ($analytics?->improvement_rate ?? 0)),
                'Rank' => $analytics?->rank_position ? '#'.$analytics?->rank_position : 'Unranked',
                'Predicted Score (%)' => $prediction ? (int) round((float) $prediction->predicted_score) : null,
                'Predicted Level' => $prediction?->predicted_level ?? 'Not available',
                'Readiness Score (%)' => $readiness ? (int) round((float) $readiness->readiness_score) : null,
                'Readiness Level' => $readiness?->readiness_level ?? 'Not available',
                'Recommendation' => $recommendation?->recommendation_text ?? 'No recommendation available',
            ];

            $exportRows = [
                ['Metric', 'Value'],
                ...collect($stats)->map(fn ($value, $metric) => [$metric, $value ?? 'Not available'])->values()->all(),
                [],
                ...$rows,
            ];

            return response()->json([
                'filename' => 'student-results-'.now()->format('Ymd-His').'.xlsx',
                'rows' => $exportRows,
            ]);
        }

        if ($format === 'pdf') {
            $analytics = StudentAnalytics::where('student_id', auth()->id())->first();
            $prediction = Prediction::where('student_id', auth()->id())
                ->whereNull('subject_id')
                ->latest('updated_at')
                ->first();
            $readiness = AcademicReadiness::where('student_id', auth()->id())->first();
            $recommendation = Recommendation::where('student_id', auth()->id())
                ->with('subject')
                ->latest()
                ->first();

            $stats = [
                'Completed Exams' => $attempts->count(),
                'Average Score (%)' => (int) round((float) ($analytics?->average_score ?? 0)),
                'Improvement Rate (%)' => (int) round((float) ($analytics?->improvement_rate ?? 0)),
                'Rank' => $analytics?->rank_position ? '#'.$analytics?->rank_position : 'Unranked',
                'Predicted Score (%)' => $prediction ? (int) round((float) $prediction->predicted_score) : null,
                'Predicted Level' => $prediction?->predicted_level ?? 'Not available',
                'Readiness Score (%)' => $readiness ? (int) round((float) $readiness->readiness_score) : null,
                'Readiness Level' => $readiness?->readiness_level ?? 'Not available',
                'Recommendation' => $recommendation?->recommendation_text ?? 'No recommendation available',
            ];

            $html = view('reports.dashboard', [
                'title' => 'Student Dashboard Report',
                'subtitle' => trim((auth()->user()->fname ?? '').' '.(auth()->user()->lname ?? '')) ?: 'Student',
                'stats' => $stats,
                'tableHeaders' => array_shift($rows),
                'tableRows' => $rows,
            ], )->render();

            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="student-dashboard-'.now()->format('Ymd-His').'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($rows): void {
            $stream = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($stream, $row);
            }
            fclose($stream);
        }, 'student-results-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
