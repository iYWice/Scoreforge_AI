@extends('layouts.app')

@section('title', 'Subject Management | AI-Q')
@section('page-title', 'Subject Management')

@section('content')
<div class="space-y-6 aiq-subject-management-admin" x-data="{ createOpen: false, editSubject: null, assignSubject: null }">
    <div class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Subjects</h1>
            <p class="mt-1 text-sm text-slate-500">Manage subjects available to classes and examinations.</p>
        </div>
        <button type="button" @click="createOpen = true"
            class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">+ Add Subject</button>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700 aiq-alert aiq-alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700 aiq-alert aiq-alert-error">
            <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.subjects.index') }}"
        class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 aiq-panel sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
        <label class="block text-xs font-semibold text-slate-600">
            From
            <input type="datetime-local" name="date_from" value="{{ request('date_from') }}"
                class="mt-1 w-full rounded-xl border-slate-300 text-sm aiq-field">
        </label>
        <label class="block text-xs font-semibold text-slate-600">
            Until
            <input type="datetime-local" name="date_to" value="{{ request('date_to') }}"
                class="mt-1 w-full rounded-xl border-slate-300 text-sm aiq-field">
        </label>
        <div class="flex gap-2">
            <button class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-medium text-white aiq-button aiq-button-secondary">Apply</button>
            @if(request()->filled('date_from') || request()->filled('date_to'))
                <a href="{{ route('admin.subjects.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 aiq-button aiq-button-secondary">Clear</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white aiq-panel">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">Subject</th>
                    <th class="px-5 py-4">Assigned Teachers</th>
                    <th class="px-5 py-4">Classes</th>
                    <th class="px-5 py-4">Exams</th>
                    <th class="px-5 py-4">Created At</th>
                    <th class="px-5 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($subjects as $subject)
                <tr>
                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $subject->name }}</td>
                    <td class="px-5 py-4">
                        @forelse($subject->teachers as $teacher)
                            <span class="mr-1 inline-flex rounded-full bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700">
                                {{ trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email }}
                            </span>
                        @empty
                            <span class="text-slate-500">No teacher assigned</span>
                        @endforelse
                    </td>
                    <td class="px-5 py-4">{{ $subject->class_subjects_count }}</td>
                    <td class="px-5 py-4">{{ $subject->exams_count }}</td>
                    <td class="px-5 py-4">{{ $subject->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-5 py-4">
                        <div class="flex flex-wrap justify-end gap-2">
                            <button type="button"
                                @click="assignSubject = {{ Illuminate\Support\Js::from(['id' => $subject->id, 'name' => $subject->name, 'teacher_ids' => $subject->teachers->pluck('id')->all()]) }}"
                                class="font-medium text-emerald-700 hover:underline aiq-button aiq-button-secondary">Assign Teachers</button>
                            <button type="button" @click="editSubject = {{ Illuminate\Support\Js::from(['id' => $subject->id, 'name' => $subject->name, 'teacher_ids' => $subject->teachers->pluck('id')->all()]) }}"
                                class="font-medium text-indigo-600 hover:underline aiq-button aiq-button-secondary">Edit</button>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}" onsubmit="return confirm('Delete this subject?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-medium text-red-600 hover:underline aiq-button aiq-button-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500 aiq-panel">No subjects found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $subjects->links() }}

    <div x-show="createOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl aiq-panel">
            <div class="mb-5 flex items-center justify-between"><h2 class="text-lg font-bold">Create Subject</h2><button type="button" @click="createOpen = false" class="aiq-button aiq-button-secondary" style="width:40px;min-width:40px;height:40px;min-height:40px;padding:0">✕</button></div>
            <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-4">
                @csrf
                <input name="name" required maxlength="255" placeholder="Subject name" class="w-full rounded-xl border-slate-300 aiq-field">
                <div class="grid gap-4">
                    <label class="block text-xs font-semibold text-slate-600">
                        Teachers
                        <div class="mt-1 grid grid-cols-2 gap-2">
                            @foreach($teachers as $teacher)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 p-2 text-sm font-medium">
                                    <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}">
                                    {{ trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email }}
                                </label>
                            @endforeach
                        </div>
                    </label>
                </div>
                <button class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary">Create Subject</button>
            </form>
        </div>
    </div>

    <div x-show="editSubject" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl aiq-panel">
            <div class="mb-5 flex items-center justify-between"><h2 class="text-lg font-bold">Edit Subject</h2><button type="button" @click="editSubject = null" class="aiq-button aiq-button-secondary" style="width:40px;min-width:40px;height:40px;min-height:40px;padding:0">✕</button></div>
            <template x-if="editSubject">
                <form method="POST" :action="'{{ url('/admin/subjects') }}/' + editSubject.id" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input name="name" x-model="editSubject.name" required maxlength="255" class="w-full rounded-xl border-slate-300 aiq-field">
                    <div class="grid gap-4">
                        <label class="block text-xs font-semibold text-slate-600">
                            Teachers
                            <div class="mt-1 grid grid-cols-2 gap-2">
                                @foreach($teachers as $teacher)
                                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 p-2 text-sm font-medium">
                                        <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}"
                                            :checked="editSubject.teacher_ids.includes({{ $teacher->id }})">
                                        {{ trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email }}
                                    </label>
                                @endforeach
                            </div>
                        </label>
                    </div>
                    <button class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary">Save Changes</button>
                </form>
            </template>
        </div>
    </div>

    <div x-show="assignSubject" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl aiq-panel">
            <div class="mb-5 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold">Assign Teachers</h2>
                    <p class="mt-1 text-sm text-slate-500" x-text="assignSubject?.name"></p>
                </div>
                <button type="button" @click="assignSubject = null" class="aiq-button aiq-button-secondary" aria-label="Close">✕</button>
            </div>
            <template x-if="assignSubject">
                <form method="POST" :action="'{{ url('/admin/subjects') }}/' + assignSubject.id + '/teachers'" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <p class="text-sm text-slate-600">Select the teachers who should receive this subject. Clear all selections to unassign it.</p>
                    <div class="grid max-h-72 gap-2 overflow-y-auto sm:grid-cols-2">
                        @forelse($teachers as $teacher)
                            <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-200 p-3 text-sm font-medium hover:bg-slate-50">
                                <input type="checkbox" name="teacher_ids[]" :value="{{ $teacher->id }}" x-model="assignSubject.teacher_ids">
                                <span>{{ trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email }}</span>
                            </label>
                        @empty
                            <p class="text-sm text-slate-500 sm:col-span-2">No teacher accounts are available.</p>
                        @endforelse
                    </div>
                    <div class="flex justify-end gap-3">
                        <button type="button" @click="assignSubject = null" class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-700">Cancel</button>
                        <button class="rounded-xl bg-indigo-600 px-4 py-2 font-semibold text-white aiq-button aiq-button-primary">Save Assignments</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
@endsection