<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $teacherId = auth()->id();
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['newest', 'oldest', 'name_asc', 'name_desc', 'students_desc'])],
        ]);

        $classes = SchoolClass::query()
            ->where(function ($query) use ($teacherId) {
                $query->where('created_by', $teacherId)
                    ->orWhereHas('classSubjects', fn ($offerings) => $offerings->where('teacher_id', $teacherId));
            })
            ->with('subject')
            ->with(['classSubjects' => fn ($offerings) => $offerings
                ->where('teacher_id', $teacherId)
                ->with('students:id')])
            ->withCount('students')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('class_code', 'like', '%'.$search.'%');
                });
            })
            ->latest('created_at')
            ->get();

        $classes->each(function (SchoolClass $class) use ($teacherId): void {
            if ((int) $class->created_by !== (int) $teacherId) {
                $class->setAttribute(
                    'students_count',
                    $class->classSubjects->flatMap->students->unique('id')->count()
                );
            }
        });

        $classes = (match ($filters['sort'] ?? 'newest') {
            'oldest' => $classes->sortBy('created_at'),
            'name_asc' => $classes->sortBy(fn (SchoolClass $class) => mb_strtolower($class->name)),
            'name_desc' => $classes->sortByDesc(fn (SchoolClass $class) => mb_strtolower($class->name)),
            'students_desc' => $classes->sortBy([
                ['students_count', 'desc'],
                ['name', 'asc'],
            ]),
            default => $classes->sortByDesc('created_at'),
        })->values();

        $subjects = Subject::orderBy('name')->get();

        return view('teacher.classes.index', compact(
            'classes',
            'filters'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        SchoolClass::create([
            'name' => $validated['name'],
            'subject_id' => null,
            'created_by' => auth()->id(),
            'class_code' => SchoolClass::generateClassCode(),
        ]);

        return redirect()
            ->route('teacher.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class)
    {
        $teacherId = auth()->id();
        $isSectionOwner = (int) $class->created_by === (int) $teacherId;
        $teacherOfferings = $class->classSubjects()
            ->where('teacher_id', $teacherId)
            ->with(['subject', 'students'])
            ->get();

        abort_unless($isSectionOwner || $teacherOfferings->isNotEmpty(), 403);

        $class->load([
            'subject',
        ]);

        if ($isSectionOwner) {
            $class->load(['students', 'exams' => fn ($query) => $query->latest()]);
        } else {
            $offeringIds = $teacherOfferings->modelKeys();
            $students = $teacherOfferings
                ->flatMap(fn ($offering) => $offering->students)
                ->unique('id')
                ->values();

            $class->setRelation('students', $students);
            $class->setRelation('exams', $class->exams()
                ->whereIn('class_subject_id', $offeringIds)
                ->latest()
                ->get());
        }

        return view(
            'teacher.classes.show',
            compact('class', 'isSectionOwner', 'teacherOfferings')
        );
    }

    public function update(
        Request $request,
        SchoolClass $class
    ) {
        abort_if(
            $class->created_by !== auth()->id(),
            403
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $class->update($validated);

        return back()->with(
            'success',
            'Class updated successfully.'
        );
    }

    public function removeStudent(SchoolClass $class, User $student)
    {
        abort_unless(
            (int) $class->created_by === (int) auth()->id(),
            403
        );

        abort_unless($student->role === 'student', 404);

        $isEnrolled = $class->students()
            ->where('users.id', $student->id)
            ->exists();

        abort_unless($isEnrolled, 404);

        // Remove this student from every subject offering in this class.
        foreach ($class->classSubjects()->get() as $offering) {
            $offering->students()->detach($student->id);
        }

        // Remove the class enrollment. Exam attempts are preserved.
        $class->students()->detach($student->id);

        app(ActivityLogger::class)->log(
            'class.student_removed',
            'Teacher removed a student from a class.',
            $class,
            ['student_id' => $student->id]
        );

        return back()->with('success', 'Student removed from the class.');
    }
}
