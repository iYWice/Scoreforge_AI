@extends('layouts.app')

@section('title', 'Exam Management | AI-Q')
@section('page-title', 'Examination Management')

@section('content')
@php
    $statuses = ['draft', 'published', 'closed'];
    $fieldClass = 'w-full rounded-xl border-slate-300 aiq-field';
    $offeringsById = $offerings->keyBy('id');
@endphp

<div
    class="space-y-6 aiq-exam-management"
    x-data="{ createOpen: false, editExam: null }"
    @keydown.escape.window="createOpen = false; editExam = null"
>
    <div class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Examination Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Monitor all examination records and publication statuses.
            </p>
        </div>

        <button
            type="button"
            @click="createOpen = true"
            class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white aiq-button aiq-button-primary"
        >
            + Add Examination
        </button>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700 aiq-alert aiq-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-red-50 p-4 text-sm text-red-700 aiq-alert aiq-alert-error">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="GET"
        action="{{ route('admin.exams.index') }}"
        class="grid min-w-0 gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_190px_auto] sm:items-center aiq-panel p-4"
    >
        <input
            type="search"
            name="search"
            aria-label="Search examinations"
            value="{{ request('search') }}"
            placeholder="Search exam, code or teacher..."
            class="w-full min-w-0 rounded-xl border-slate-300 text-sm sm:col-span-2 lg:col-span-1 aiq-field"
        >

        <select name="status" aria-label="Filter by status" class="{{ $fieldClass }}">
            <option value="">All Statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <div>
            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Created from</label>
            <input type="datetime-local" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>
        <div>
            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wider text-slate-400">Created until</label>
            <input type="datetime-local" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-xl border-slate-300 text-sm">
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-medium text-white aiq-button aiq-button-secondary">Apply</button>
            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.exams.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 aiq-button aiq-button-secondary">Clear</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white aiq-panel">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">Examination</th>
                    <th class="px-5 py-4">Teacher</th>
                    <th class="px-5 py-4">Class / Offering</th>
                    <th class="px-5 py-4">Questions</th>
                    <th class="px-5 py-4">Attempts</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($exams as $exam)
                    @php
                        $offering = $offeringsById->get($exam->class_subject_id);
                        $sectionName = $exam->class?->name ?? 'Unassigned';
                        $subjectName = $exam->subject?->name ?? 'Unknown subject';

                        if ($offering) {
                            $offeringLabel = "EDP {$offering->edp_code} — {$sectionName} — {$subjectName}";
                        } elseif ($exam->class_subject_id !== null) {
                            $offeringLabel = "Offering #{$exam->class_subject_id} — {$sectionName} — {$subjectName}";
                        } else {
                            $offeringLabel = "No offering recorded — {$sectionName} — {$subjectName}";
                        }

                        $editData = [
                            'update_url' => route('admin.exams.update', $exam),
                            'class_subject_id' => $exam->class_subject_id === null
                                ? ''
                                : (string) $exam->class_subject_id,
                            'offering_label' => $offeringLabel,
                            'has_attempts' => $exam->attempts_count > 0,
                            'title' => $exam->title,
                            'total_items' => $exam->total_items,
                            'duration' => $exam->duration,
                            'passing_score' => $exam->passing_score,
                            'status' => $exam->status,
                        ];
                    @endphp

                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $exam->title }}</p>
                            <p class="text-xs text-slate-500">{{ $exam->exam_code }}</p>
                        </td>
                        <td class="px-5 py-4">
                            {{ $exam->teacher?->fname }} {{ $exam->teacher?->lname }}
                        </td>
                        <td class="px-5 py-4">
                            <p>{{ $sectionName }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $subjectName }}
                                @if ($offering)
                                    · EDP {{ $offering->edp_code }}
                                @endif
                            </p>
                        </td>
                        <td class="px-5 py-4">{{ $exam->questions_count }}</td>
                        <td class="px-5 py-4">{{ $exam->attempts_count }}</td>
                        <td class="px-5 py-4">
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold capitalize text-indigo-700 aiq-badge">
                                {{ $exam->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex flex-wrap justify-end gap-2">
                                <a
                                    href="{{ route('admin.exams.show', $exam) }}"
                                    class="font-semibold text-indigo-600 hover:underline aiq-button aiq-button-secondary"
                                >
                                    View
                                </a>

                                <button
                                    type="button"
                                    @click="editExam = {{ Illuminate\Support\Js::from($editData) }}"
                                    class="font-semibold text-slate-700 hover:underline aiq-button aiq-button-secondary"
                                >
                                    Edit
                                </button>

                                <form
                                    method="POST"
                                    action="{{ route('admin.exams.destroy', $exam) }}"
                                    onsubmit="return confirm('Delete this examination?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="font-semibold text-red-600 hover:underline aiq-button aiq-button-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                            No examinations found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $exams->links() }}

    @foreach (['create', 'edit'] as $mode)
        @php
            $isEdit = $mode === 'edit';
            $heading = $isEdit ? 'Edit Examination' : 'Create Examination';
            $openExpression = $isEdit ? 'editExam !== null' : 'createOpen';
            $closeExpression = $isEdit ? 'editExam = null' : 'createOpen = false';
        @endphp

        <template x-if="{{ $openExpression }}">
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="{{ $mode }}-exam-heading"
                class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4"
            >
                <div class="my-auto max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl aiq-panel">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 id="{{ $mode }}-exam-heading" class="text-lg font-bold">
                            {{ $heading }}
                        </h2>

                        <button
                            type="button"
                            aria-label="Close dialog"
                            @click="{{ $closeExpression }}"
                            class="aiq-button aiq-button-secondary"
                        >
                            ✕
                        </button>
                    </div>

                    <form
                        method="POST"
                        @if ($isEdit)
                            :action="editExam.update_url"
                        @else
                            action="{{ route('admin.exams.store') }}"
                        @endif
                        class="grid gap-4 sm:grid-cols-2"
                    >
                        @csrf
                        @if ($isEdit)
                            @method('PATCH')
                        @endif

                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-sm font-medium">Exam title</span>
                            <input
                                type="text"
                                name="title"
                                maxlength="255"
                                required
                                @if ($isEdit) x-model="editExam.title" @endif
                                class="{{ $fieldClass }}"
                            >
                        </label>

                        <div class="sm:col-span-2">
                            <label
                                for="{{ $mode }}-offering"
                                class="mb-1 block text-sm font-medium"
                            >
                                Subject offering
                            </label>

                            @if ($isEdit)
                                <template x-if="editExam.has_attempts">
                                    <div>
                                        <input
                                            id="edit-locked-offering"
                                            type="text"
                                            aria-label="Recorded subject offering"
                                            :value="editExam.offering_label"
                                            readonly
                                            class="{{ $fieldClass }}"
                                        >
                                        <input
                                            type="hidden"
                                            name="class_subject_id"
                                            :value="editExam.class_subject_id"
                                        >
                                        <p class="mt-1 text-xs text-slate-500">
                                            This offering is locked because the exam has student attempts.
                                        </p>
                                    </div>
                                </template>
                            @endif

                            <select
                                id="{{ $mode }}-offering"
                                name="class_subject_id"
                                required
                                @if ($isEdit)
                                    x-model="editExam.class_subject_id"
                                    x-show="!editExam.has_attempts"
                                    :disabled="editExam.has_attempts"
                                @endif
                                class="{{ $fieldClass }}"
                            >
                                <option value="">Select a subject offering</option>
                                @foreach ($offerings as $choice)
                                    <option value="{{ $choice->id }}">
                                        EDP {{ $choice->edp_code }} —
                                        {{ $choice->schoolClass?->name }} —
                                        {{ $choice->subject?->name }} —
                                        {{ $choice->teacher?->fname }} {{ $choice->teacher?->lname }}
                                    </option>
                                @endforeach
                            </select>

                            @if ($offerings->isEmpty())
                                <p class="mt-1 text-sm text-slate-500">
                                    No subject offerings with an assigned teacher are available.
                                </p>
                            @endif
                        </div>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Total items</span>
                            <input
                                type="number"
                                name="total_items"
                                min="1"
                                required
                                @if ($isEdit) x-model="editExam.total_items" @endif
                                class="{{ $fieldClass }}"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Duration (minutes)</span>
                            <input
                                type="number"
                                name="duration"
                                min="1"
                                required
                                @if ($isEdit)
                                    x-model="editExam.duration"
                                @else
                                    value="60"
                                @endif
                                class="{{ $fieldClass }}"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Passing score (%)</span>
                            <input
                                type="number"
                                name="passing_score"
                                min="0"
                                max="100"
                                required
                                @if ($isEdit)
                                    x-model="editExam.passing_score"
                                @else
                                    value="75"
                                @endif
                                class="{{ $fieldClass }}"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Status</span>
                            <select
                                name="status"
                                required
                                @if ($isEdit) x-model="editExam.status" @endif
                                class="{{ $fieldClass }}"
                            >
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </label>

                        <button
                            type="submit"
                            class="sm:col-span-2 w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary"
                        >
                            {{ $isEdit ? 'Save Changes' : 'Create Examination' }}
                        </button>
                    </form>
                </div>
            </div>
        </template>
    @endforeach
</div>
@endsection