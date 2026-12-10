@extends('layouts.app')

@section('title', 'Teacher Feedback')
@section('eyebrow', 'My Feedback')

@section('content')
<div class="mx-auto max-w-4xl space-y-6 aiq-teacher-feedback">
    <header class="aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <h1 class="text-2xl font-extrabold text-slate-950">Teacher Feedback</h1>
        <p class="mt-1 text-sm text-slate-500">
            Browse feedback from your teachers, filtered by class, subject, or teacher.
        </p>
    </header>

    <form method="GET" action="{{ route('student.feedback.index') }}" class="aiq-panel space-y-4 p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <label class="block text-sm font-semibold text-slate-700">
                Feedback type
                <select name="scope" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="all" @selected(($filters['scope'] ?? 'all') === 'all')>All feedback</option>
                    <option value="overall" @selected(($filters['scope'] ?? '') === 'overall')>Overall performance</option>
                    <option value="exam" @selected(($filters['scope'] ?? '') === 'exam')>Exam reviews</option>
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Teacher
                <select name="teacher_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All teachers</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((string) ($filters['teacher_id'] ?? '') === (string) $teacher->id)>
                            {{ trim($teacher->fname.' '.$teacher->lname) }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Class
                <select name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $class->id)>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Subject
                <select name="subject_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) ($filters['subject_id'] ?? '') === (string) $subject->id)>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Order
                <select name="sort" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="newest" @selected($sort === 'newest')>Newest first</option>
                    <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
                </select>
            </label>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="aiq-button aiq-button-primary rounded-xl px-4 py-2 text-sm font-semibold">
                Apply filters
            </button>
            <a href="{{ route('student.feedback.index') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-700">
                Clear filters
            </a>
            <p class="text-xs text-slate-500">Class and subject filters apply to exam reviews.</p>
        </div>
    </form>

    <div class="space-y-4">
        @forelse($analyses as $analysis)
            <article class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wide text-indigo-600">
                    @if($analysis->scope === 'overall')
                        <span class="aiq-badge">Overall performance · all classes and subjects</span>
                    @else
                        <span class="aiq-badge">{{ $analysis->attempt?->exam?->title ?? 'Exam review' }}</span>
                        @php
                            $exam = $analysis->attempt?->exam;
                            $subjectName = $exam?->offering?->subject?->name ?? $exam?->subject?->name;
                            $className = $exam?->offering?->schoolClass?->name ?? $exam?->class?->name;
                        @endphp
                        @if($subjectName)
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">{{ $subjectName }}</span>
                        @endif
                        @if($className)
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">{{ $className }}</span>
                        @endif
                    @endif
                </div>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">
                    {{ $analysis->content }}
                </p>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                    <span>From {{ trim(($analysis->teacher?->fname ?? '').' '.($analysis->teacher?->lname ?? 'your teacher')) }}</span>
                    <span>Sent {{ $analysis->sent_at?->format('M d, Y g:i A') }}</span>
                </div>

                @if($analysis->attempt)
                    <a href="{{ route('student.exam.result', $analysis->attempt) }}"
                       class="mt-3 inline-flex items-center rounded-xl text-sm font-semibold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                        Open exam result →
                    </a>
                @endif
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 aiq-panel">
                Your teacher hasn’t sent feedback yet.
            </p>
        @endforelse
    </div>

    {{ $analyses->links() }}
</div>
@endsection