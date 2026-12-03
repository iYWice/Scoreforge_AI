<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        Exam::closeExpiredForTeacher(auth()->user());

        $exams = Exam::where('created_by', auth()->id())
            ->withCount('questions')
            ->when($request->filled('date_from'), fn ($query) => $query->where('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->where('created_at', '<=', $request->input('date_to')))
            ->latest()
            ->get();

        $offerings = $this->assignedOfferings();

        return view('teacher.exams.index', compact('exams', 'offerings'));
    }

    public function create()
    {
        $offerings = $this->assignedOfferings();

        return view('teacher.exams.create', compact('offerings'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatedExamData($request);

        $validated['exam_code'] = $this->generateExamCode();
        $validated['created_by'] = auth()->id();
        $validated['status'] = 'draft';

        $exam = Exam::create($validated);

        app(ActivityLogger::class)->log(
            'exam.created',
            'Teacher created an examination.',
            $exam,
            [
                'class_subject_id' => $exam->class_subject_id,
                'randomize_questions' => (bool) $exam->randomize_questions,
                'opens_at' => $exam->opens_at?->toIso8601String(),
                'closes_at' => $exam->closes_at?->toIso8601String(),
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Exam created successfully.',
            ]);
        }

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam)
    {
        if ((int) $exam->created_by !== (int) auth()->id()) {
            abort(403, 'You are not authorized to view this exam.');
        }

        $exam->closeIfExpired();
        $exam->load(['attempts.student', 'offering.students']);

        $offering = $exam->offering;

        // Older exams may still be missing class_subject_id.
        // Use a roster only when the original assignment has one exact match.
        if ($exam->class_subject_id === null) {
            $matches = ClassSubject::query()
                ->where('teacher_id', $exam->created_by)
                ->where('class_id', $exam->class_id)
                ->where('subject_id', $exam->subject_id)
                ->limit(2)
                ->get();

            if ($matches->count() === 1) {
                $offering = $matches->first();
                $offering->load('students');
            }
        }

        $eligibleStudents = $offering?->students ?? collect();
        $attemptedStudentIds = $exam->attempts
            ->pluck('student_id')
            ->filter()
            ->unique();

        $notTakenStudents = $eligibleStudents
            ->whereNotIn('id', $attemptedStudentIds)
            ->values();

        return view('teacher.exams.show', compact('exam', 'notTakenStudents'));
    }

    public function edit(Exam $exam)
    {
        if ((int) $exam->created_by !== (int) auth()->id()) {
            abort(403, 'You are not authorized to edit this exam.');
        }

        $exam->closeIfExpired();

        $offerings = $this->assignedOfferings();

        return view('teacher.exams.edit', compact('exam', 'offerings'));
    }

    public function update(Request $request, Exam $exam)
    {
        if ((int) $exam->created_by !== (int) auth()->id()) {
            abort(403, 'You are not authorized to update this exam.');
        }

        $validated = $this->validatedExamData($request);

        $exam->closeIfExpired();

        if ($exam->class_subject_id === null) {
            // A legacy exam with attempts can be linked to an EDP offering
            // within its original class and subject.
            $changesAssignment =
                (int) $exam->class_id !== (int) $validated['class_id'] ||
                (int) $exam->subject_id !== (int) $validated['subject_id'];
        } else {
            $changesAssignment =
                (int) $exam->class_subject_id !== (int) $validated['class_subject_id'];
        }

        if ($changesAssignment && $exam->attempts()->exists()) {
            throw ValidationException::withMessages([
                'class_subject_id' => 'This exam already has attempts. Its offering cannot be changed.',
            ]);
        }

        if ($request->boolean('publish_after_save')) {
            if (! $exam->questions()->exists()) {
                return back()
                    ->withInput()
                    ->with('error', 'You cannot publish an exam without questions.');
            }

            $opening = $validated['opens_at'] ?? null;
            $deadline = $validated['closes_at'] ?? null;

            if ($deadline !== null && now()->gte($deadline)) {
                return back()
                    ->withInput()
                    ->with('error', 'The new deadline must be in the future.');
            }

            if ($opening === null || now()->gte($opening)) {
                $validated['status'] = 'published';
            }
        }

        $exam->update($validated);

        app(ActivityLogger::class)->log(
            'exam.updated',
            'Teacher updated an examination.',
            $exam,
            [
                'class_subject_id' => $exam->class_subject_id,
                'randomize_questions' => (bool) $exam->randomize_questions,
                'opens_at' => $exam->opens_at?->toIso8601String(),
                'closes_at' => $exam->closes_at?->toIso8601String(),
                'status' => $exam->status,
            ]
        );

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        if ((int) $exam->created_by !== (int) auth()->id()) {
            abort(403);
        }

        app(ActivityLogger::class)->log(
            'exam.deleted',
            'Teacher deleted an examination.',
            $exam
        );

        $exam->delete();

        return redirect()
            ->route('teacher.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }

    public function updateStatus(Request $request, Exam $exam)
    {
        if ((int) $exam->created_by !== (int) auth()->id()) {
            abort(403, 'You are not authorized to modify this exam.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        $status = $validated['status'];

        if ($status === 'published' && ! $exam->questions()->exists()) {
            return back()->with(
                'error',
                'You cannot publish an exam without questions.'
            );
        }

        $exam->update(['status' => $status]);

        app(ActivityLogger::class)->log(
            $status === 'published' ? 'exam.published' : 'exam.status_changed',
            'Teacher changed the examination status.',
            $exam,
            ['status' => $status]
        );

        return back()->with('success', $status === 'published'
            ? 'Exam published successfully. Students and offering lists are now refreshed.'
            : 'Exam status updated successfully. The publication state is now refreshed.');
    }

    private function assignedOfferings()
    {
        return ClassSubject::query()
            ->where('teacher_id', auth()->id())
            ->with(['schoolClass', 'subject'])
            ->orderBy('edp_code')
            ->get();
    }

    private function validatedExamData(Request $request): array
    {
        $teacherId = auth()->id();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'class_subject_id' => [
                'bail',
                'required',
                'integer',
                Rule::exists('class_subjects', 'id')
                    ->where('teacher_id', $teacherId),
            ],
            'total_items' => ['required', 'integer', 'min:1'],
            'duration' => ['required', 'integer', 'min:1'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date', 'after:opens_at'],
            'randomize_questions' => ['nullable', 'boolean'],
        ], [
            'class_subject_id.required' => 'Select a subject offering.',
            'class_subject_id.exists' => 'Select a subject offering assigned to you.',
        ]);

        $offering = ClassSubject::query()
            ->where('teacher_id', $teacherId)
            ->findOrFail($validated['class_subject_id']);

        $validated['class_subject_id'] = $offering->id;
        $validated['class_id'] = $offering->class_id;
        $validated['subject_id'] = $offering->subject_id;
        $validated['randomize_questions'] = $request->boolean('randomize_questions');
        $validated['passing_score'] = (int) ceil($validated['total_items'] * 0.75);

        return $validated;
    }

    private function generateExamCode(?string $subjectName = null)
    {
        $prefix = $subjectName
            ? strtoupper(substr($subjectName, 0, 4))
            : 'EXAM';

        do {
            $code = $prefix.'-'.strtoupper(Str::random(4));
        } while (Exam::where('exam_code', $code)->exists());

        return $code;
    }
}
