<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentPerformanceAnalysis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $student = $request->user();
        $filters = $request->validate([
            'scope' => ['nullable', 'in:all,overall,exam'],
            'teacher_id' => ['nullable', 'integer', 'min:1'],
            'class_id' => ['nullable', 'integer', 'min:1'],
            'subject_id' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:newest,oldest'],
        ]);

        $visibleAnalyses = StudentPerformanceAnalysis::query()
            ->where('student_id', $student->id)
            ->whereNotNull('sent_at')
            ->where(function ($query) use ($student) {
                $query->where('scope', 'overall')
                    ->orWhereHas('attempt.exam', fn ($exams) => $exams->availableToStudent($student));
            });

        $teachers = User::query()
            ->whereIn('id', (clone $visibleAnalyses)->select('teacher_id')->distinct())
            ->orderBy('fname')
            ->orderBy('lname')
            ->get(['id', 'fname', 'lname']);

        $feedbackContext = DB::table('student_performance_analyses as analyses')
            ->join('exam_attempts as attempts', 'analyses.exam_attempt_id', '=', 'attempts.id')
            ->join('exams', 'attempts.exam_id', '=', 'exams.id')
            ->join('class_subjects as offerings', 'exams.class_subject_id', '=', 'offerings.id')
            ->join('subject_enrollments as enrollments', function ($join) use ($student) {
                $join->on('offerings.id', '=', 'enrollments.class_subject_id')
                    ->where('enrollments.student_id', '=', $student->id);
            })
            ->where('analyses.student_id', $student->id)
            ->where('attempts.student_id', $student->id)
            ->whereNotNull('analyses.sent_at');

        $classes = (clone $feedbackContext)
            ->join('classes', 'offerings.class_id', '=', 'classes.id')
            ->select('classes.id', 'classes.name')
            ->distinct()
            ->orderBy('classes.name')
            ->get();

        $subjects = (clone $feedbackContext)
            ->join('subjects', 'offerings.subject_id', '=', 'subjects.id')
            ->select('subjects.id', 'subjects.name')
            ->distinct()
            ->orderBy('subjects.name')
            ->get();

        $analysisQuery = (clone $visibleAnalyses)->with([
            'teacher',
            'attempt.exam.subject',
            'attempt.exam.class',
            'attempt.exam.offering.subject',
            'attempt.exam.offering.schoolClass',
        ]);

        if (($filters['scope'] ?? 'all') !== 'all') {
            $analysisQuery->where('scope', $filters['scope']);
        }

        if (! empty($filters['teacher_id'])) {
            $analysisQuery->where('teacher_id', $filters['teacher_id']);
        }

        if (! empty($filters['class_id']) || ! empty($filters['subject_id'])) {
            $analysisQuery->whereHas('attempt.exam', function ($exams) use ($student, $filters) {
                $exams->availableToStudent($student)
                    ->whereHas('offering', function ($offerings) use ($filters) {
                        if (! empty($filters['class_id'])) {
                            $offerings->where('class_id', $filters['class_id']);
                        }

                        if (! empty($filters['subject_id'])) {
                            $offerings->where('subject_id', $filters['subject_id']);
                        }
                    });
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        $analysisQuery->orderBy('sent_at', $sort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $sort === 'oldest' ? 'asc' : 'desc');

        $analyses = $analysisQuery->paginate(15)->withQueryString();

        return view('student.feedback.index', compact(
            'analyses',
            'classes',
            'subjects',
            'teachers',
            'filters',
            'sort',
        ));
    }
}
