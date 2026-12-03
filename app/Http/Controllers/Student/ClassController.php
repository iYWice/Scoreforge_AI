<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    /**
     * Show classes joined by the current student.
     */
    public function index()
    {
        $classes = auth()->user()
            ->enrolledClasses()
            ->with([
                'subject',
                'teacher',
            ])
            ->withCount([
                'exams as published_exams_count' => function ($query) {
                    $query->availableToStudent(auth()->user())
                        ->where('status', 'published')
                        ->where(function ($availability) {
                            $availability->whereNull('closes_at')
                                ->orWhere('closes_at', '>', now());
                        });
                },
            ])
            ->latest('class_enrollments.created_at')
            ->get();

        return view(
            'student.classes.index',
            compact('classes')
        );
    }

    /**
     * Join a class using its class code.
     */
    public function join(Request $request)
    {
        $validated = $request->validate([
            'class_code' => [
                'required',
                'string',
                'max:10',
            ],
        ]);

        $code = strtoupper(
            trim($validated['class_code'])
        );

        $class = SchoolClass::where(
            'class_code',
            $code
        )->first();

        if (! $class) {
            return back()
                ->withInput()
                ->withErrors([
                    'class_code' => 'The class code you entered is invalid.',
                ]);
        }

        $student = auth()->user();

        if (
            $student->enrolledClasses()
                ->where('classes.id', $class->id)
                ->exists()
        ) {
            return back()->with(
                'info',
                'You are already enrolled in this class.'
            );
        }

        $student->enrolledClasses()->attach(
            $class->id,
            [
                'joined_at' => now(),
            ]
        );
        $class->load('classSubjects');

        return redirect()
            ->route('student.classes.show', $class)
            ->with(
                'success',
                'You joined the section. Select only the EDP offerings you are taking.'
            );
    }

    /**
     * Open a joined class.
     */
    public function show(SchoolClass $class)
    {
        $student = auth()->user();

        $isEnrolled = $student
            ->enrolledClasses()
            ->where(
                'classes.id',
                $class->id
            )
            ->exists();

        abort_unless($isEnrolled, 403);

        $class->load([
            'subject',
            'teacher',
            'classSubjects' => function ($query) use ($student) {
                $query->whereHas('students', function ($students) use ($student) {
                    $students->where('users.id', $student->id);
                })->with('subject');
            },
            'exams' => function ($query) use ($student) {
                $query->availableToStudent($student)
                    ->where('status', 'published')
                    ->where(function ($availability) {
                        $availability->whereNull('closes_at')
                            ->orWhere('closes_at', '>', now());
                    })
                    ->latest();
            },
        ]);

        return view(
            'student.classes.show',
            compact('class')
        );
    }

    /**
     * Update the EDP offerings for the student in a class.
     */
    public function updateOfferings(Request $request, SchoolClass $class)
    {
        $student = auth()->user();

        abort_unless(
            $student->enrolledClasses()->where('classes.id', $class->id)->exists(),
            403
        );

        $validated = $request->validate([
            'offering_ids' => ['nullable', 'array'],
            'offering_ids.*' => ['integer'],
        ]);

        $offeringIds = collect($validated['offering_ids'] ?? [])
            ->filter(fn (int $id) => ClassSubject::whereKey($id)
                ->where('class_id', $class->id)
                ->exists())
            ->unique()
            ->values();

        $class->classSubjects->each(function (ClassSubject $offering) use ($student): void {
            $offering->students()->detach($student->id);
        });

        foreach ($offeringIds as $offeringId) {
            $offering = ClassSubject::findOrFail($offeringId);
            $offering->students()->syncWithoutDetaching([
                $student->id => ['assigned_by' => $offering->teacher_id],
            ]);
        }

        return back()->with('success', 'Your EDP offerings were updated.');
    }
}
