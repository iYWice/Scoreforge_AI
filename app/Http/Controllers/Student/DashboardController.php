<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicReadiness;
use App\Models\ExamAttempt;
use App\Models\Prediction;
use App\Models\Recommendation;
use App\Models\StudentAnalytics;
use App\Services\StudentPerformanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        return response()->streamDownload(function () use ($request): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Exam', 'Subject', 'Score', 'Total Score', 'Percentage', 'Status', 'Submitted At']);

            ExamAttempt::with('exam.subject')
                ->where('student_id', auth()->id())
                ->where('status', 'completed')
                ->when($request->filled('date_from'), fn ($query) => $query->where('submitted_at', '>=', $request->input('date_from')))
                ->when($request->filled('date_to'), fn ($query) => $query->where('submitted_at', '<=', $request->input('date_to')))
                ->latest('submitted_at')
                ->chunk(500, function ($attempts) use ($stream): void {
                    foreach ($attempts as $attempt) {
                        $percentage = ($attempt->total_score ?? 0) > 0
                            ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                            : 0;
                        $passed = ($attempt->score ?? 0) >= ($attempt->exam?->passing_score ?? PHP_INT_MAX);
                        fputcsv($stream, [
                            $attempt->exam?->title,
                            $attempt->exam?->subject?->name,
                            $attempt->score,
                            $attempt->total_score,
                            $percentage,
                            $passed ? 'Passed' : 'Failed',
                            $attempt->submitted_at,
                        ]);
                    }
                });

            fclose($stream);
        }, 'student-results-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
