<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
            ->with(['teachers'])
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

        return view('admin.subjects.index', compact('subjects', 'teachers'));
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
}
