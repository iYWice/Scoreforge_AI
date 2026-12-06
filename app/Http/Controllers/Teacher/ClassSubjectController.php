<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::where('created_by', auth()->id())
            ->latest()
            ->get();
        $subjects = auth()->user()->teachingSubjects()
            ->orderBy('subjects.name')
            ->get();

        return view('teacher.class-subjects.index', compact(
            'classes',
            'subjects'
        ));
    }

    // CREATE CLASS
    public function storeClass(Request $request)
    {
        $validated = $request->validateWithBag(
            'classCreation',
            [
                'name' => 'required|string|max:255',
            ]
        );

        SchoolClass::create([
            'name' => $validated['name'],
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('teacher.class-subjects.index')
            ->with('success', 'Class created successfully.');
    }

    // DELETE CLASS
    public function destroyClass($id)
    {
        $class = SchoolClass::findOrFail($id);

        if ($class->exams()->exists()) {

            return back()->with(
                'error',
                'This class cannot be deleted because it is currently used by one or more exams.'
            );
        }

        $class->delete();

        return back()->with(
            'success',
            'Class deleted successfully.'
        );
    }

    // ASSIGN JOINED STUDENTS TO A SUBJECT OFFERING
    public function assignStudents(Request $request, ClassSubject $classSubject)
    {
        $class = $classSubject->schoolClass;

        abort_unless(
            $class && (int) $classSubject->teacher_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);

        $studentIds = collect($validated['student_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $eligibleStudentIds = $class->students()
            ->where('users.role', 'student')
            ->whereIn('users.id', $studentIds)
            ->pluck('users.id')
            ->map(fn ($id) => (int) $id);

        if ($eligibleStudentIds->count() !== $studentIds->count()) {
            return back()->withErrors([
                'student_ids' => 'Select students enrolled in the selected class only.',
            ]);
        }

        $syncData = $studentIds->mapWithKeys(fn ($id) => [
            $id => ['assigned_by' => auth()->id()],
        ])->all();

        // This replaces the offering's current student list with the selected list.
        $classSubject->students()->sync($syncData);

        return back()->with('success', 'Students assigned successfully. Offering rosters, exam eligibility, and student views are now refreshed.');
    }

    public function teacherSubjects()
    {
        $offerings = ClassSubject::query()
            ->where('teacher_id', auth()->id())
            ->with(['subject', 'schoolClass.students', 'students'])
            ->withCount('students')
            ->latest()
            ->get();

        $classes = SchoolClass::query()
            ->where(function ($query) {
                $query->where('created_by', auth()->id())
                    ->orWhereHas('classSubjects', fn ($offerings) => $offerings->where('teacher_id', auth()->id()));
            })
            ->with('students')
            ->orderBy('name')
            ->get();

        $students = User::query()
            ->where('role', 'student')
            ->orderBy('lname')
            ->orderBy('fname')
            ->get(['id', 'fname', 'lname', 'email']);

        return view('teacher.subjects.index', compact(
            'offerings',
            'classes',
            'students'
        ));
    }

    public function syncTeacherSubjectStudents(Request $request, ClassSubject $classSubject)
    {
        abort_unless(
            (int) $classSubject->teacher_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'distinct', 'exists:users,id'],
        ]);

        $class = $classSubject->schoolClass;

        abort_if($class === null, 404);

        $studentIds = collect($validated['student_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $eligibleStudentIds = $class->students()
            ->where('users.role', 'student')
            ->whereIn('users.id', $studentIds)
            ->pluck('users.id')
            ->map(fn ($id) => (int) $id);

        if ($eligibleStudentIds->count() !== $studentIds->count()) {
            return back()->withErrors([
                'student_ids' => 'Select students enrolled in the selected class only.',
            ]);
        }

        $syncData = $studentIds->mapWithKeys(fn ($id) => [
            $id => ['assigned_by' => auth()->id()],
        ])->all();

        $classSubject->students()->sync($syncData);

        return back()->with('success', 'Student list updated.');
    }
}
