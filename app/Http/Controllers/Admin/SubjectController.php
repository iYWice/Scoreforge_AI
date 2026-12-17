<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\PdfReportService;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $subjects = Subject::query()
            ->with(['teachers', 'classSubjects.schoolClass'])
            ->withCount(['exams', 'classSubjects'])
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', Carbon::parse($date)->startOfMinute()))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', Carbon::parse($date)->endOfMinute()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $teachers = User::query()
            ->where('role', 'teacher')
            ->orderBy('lname')
            ->orderBy('fname')
            ->get(['id', 'fname', 'lname', 'email']);

        $classes = SchoolClass::query()
            ->with('teacher')
            ->orderBy('name')
            ->get(['id', 'name', 'class_code', 'created_by']);

        return view('admin.subjects.index', compact('subjects', 'teachers', 'classes'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:subjects,name'],
            'teacher_ids' => ['required', 'array', 'min:1'],
            'teacher_ids.*' => ['required', 'integer', 'distinct', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'teacher'))],
        ]);

        $subject = Subject::create(['name' => $data['name']]);
        $subject->teachers()->sync($data['teacher_ids']);
        $logger->log('subject.created', 'Administrator created a subject and assigned teachers.', $subject);

        return back()->with('success', 'Subject created and assigned successfully.');
    }

    public function update(Request $request, Subject $subject, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('subjects', 'name')->ignore($subject->id)],
            'teacher_ids' => ['required', 'array', 'min:1'],
            'teacher_ids.*' => ['required', 'integer', 'distinct', Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'teacher'))],
        ]);

        $subject->update(['name' => $data['name']]);
        $subject->teachers()->sync($data['teacher_ids']);
        $logger->log('subject.updated', 'Administrator updated a subject and its teacher assignments.', $subject);

        return back()->with('success', 'Subject and teacher assignments updated successfully.');
    }

    public function assignTeachers(Request $request, Subject $subject, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'teacher_ids' => ['nullable', 'array'],
            'teacher_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        $subject->teachers()->sync($data['teacher_ids'] ?? []);
        $logger->log('subject.teachers_assigned', 'Administrator updated subject teacher assignments.', $subject);

        return back()->with('success', 'Subject teacher assignments updated successfully.');
    }

    public function assignClasses(Request $request, Subject $subject, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('classes', 'id'),
            ],
        ]);

        $classIds = $data['class_ids'] ?? [];

        foreach ($subject->classSubjects as $offering) {
            if (! in_array((int) $offering->class_id, array_map('intval', $classIds), true)) {
                $offering->delete();
            }
        }

        foreach ($classIds as $classId) {
            $class = SchoolClass::query()->findOrFail($classId);

            $subject->classSubjects()->firstOrCreate(
                [
                    'class_id' => $class->id,
                    'subject_id' => $subject->id,
                    'teacher_id' => $class->created_by,
                ],
                [
                    'edp_code' => 'SUB'.str_pad((string) $subject->id, 3, '0', STR_PAD_LEFT).str_pad((string) $class->id, 3, '0', STR_PAD_LEFT),
                    'schedule' => 'To be scheduled',
                ]
            );
        }

        $logger->log('subject.classes_assigned', 'Administrator updated subject class assignments.', $subject);

        return back()->with('success', 'Subject class assignments updated successfully.');
    }

    public function destroy(Subject $subject, ActivityLogger $logger): RedirectResponse
    {
        $subjectName = $subject->name;

        if ($subject->exams()->exists() || $subject->classSubjects()->exists()) {
            return back()->withErrors([
                'subject' => 'Subject cannot be deleted while it is used by classes or examinations.',
            ]);
        }

        $subject->delete();
        $logger->log('subject.deleted', 'Administrator deleted subject: '.$subjectName);

        return back()->with('success', 'Subject deleted successfully.');
    }

    public function exportPdf(Request $request, Subject $subject, PdfReportService $pdfService): Response
    {
        $subject->load(['teachers', 'classSubjects.schoolClass']);
        $subject->loadCount(['exams', 'classSubjects']);

        $teacherNames = $subject->teachers
            ->map(fn (User $teacher) => trim($teacher->fname.' '.$teacher->lname))
            ->filter()
            ->implode(', ');

        $classNames = $subject->classSubjects
            ->map(fn ($offering) => $offering->schoolClass?->name)
            ->filter()
            ->unique()
            ->implode(', ');

        return $pdfService->renderTable(
            'Subject Report',
            $subject->name,
            ['Subject', 'Assigned Teachers', 'Classes', 'Exams', 'Created At'],
            [[
                $subject->name,
                $teacherNames ?: 'Unassigned',
                $classNames ?: 'Unassigned',
                (string) $subject->exams_count,
                $subject->created_at?->format('M d, Y h:i A') ?? '—',
            ]],
            'subject-'.$subject->id.'-'.now()->format('Ymd-His')
        );
    }

    public function export(Request $request, PdfReportService $pdfReportService): Response
    {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $subjects = Subject::query()
            ->with(['teachers', 'classSubjects.schoolClass'])
            ->withCount(['exams', 'classSubjects'])
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', Carbon::parse($date)->startOfMinute()))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', Carbon::parse($date)->endOfMinute()))
            ->latest()
            ->get();

        $tableRows = $subjects->map(function (Subject $subject) {
            $teacherNames = $subject->teachers
                ->map(fn (User $teacher) => trim($teacher->fname.' '.$teacher->lname))
                ->filter()
                ->implode(', ');

            $classNames = $subject->classSubjects
                ->map(fn ($offering) => $offering->schoolClass?->name)
                ->filter()
                ->unique()
                ->implode(', ');

            return [
                $subject->name,
                $teacherNames ?: 'Unassigned',
                $classNames ?: 'Unassigned',
                (string) $subject->exams_count,
                $subject->created_at?->format('M d, Y h:i A') ?? '—',
            ];
        })->all();

        app(ActivityLogger::class)->log('report.subjects_exported', 'Administrator exported the subject records.');

        return $pdfReportService->renderTable(
            'Subject Management Report',
            'Subjects, teacher assignments, classes, and examinations',
            ['Subject', 'Assigned Teachers', 'Classes', 'Exams', 'Created At'],
            $tableRows,
            'subjects-'.now()->format('Ymd-His')
        );
    }
}
