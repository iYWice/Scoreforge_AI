@extends('layouts.app')

@section('title', 'Exam History')
@section('eyebrow', 'Examination History')

@section('content')
<div class="space-y-6 aiq-exam-history">
    <div class="flex flex-wrap items-end justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-950">
                Your exam history
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Review your completed exams and results.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('student.exam-history.export', request()->query()) }}" class="rounded-xl bg-slate-950 px-4 py-2 text-xs font-bold text-white">Export CSV</a>
            <a
                href="{{ route('student.dashboard') }}"
                class="text-sm font-bold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                ← Back to dashboard
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('student.exam.history') }}" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <input type="datetime-local" name="date_from" value="{{ request('date_from') }}" class="rounded-xl border-slate-300 text-sm" aria-label="Submitted from">
        <input type="datetime-local" name="date_to" value="{{ request('date_to') }}" class="rounded-xl border-slate-300 text-sm" aria-label="Submitted until">
        <button class="rounded-xl bg-slate-950 px-4 py-2 text-xs font-bold text-white">Apply Filters</button>
        <a href="{{ route('student.exam.history') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-center text-xs font-bold text-slate-600">Clear</a>
    </form>

    <div class="grid gap-3">
        @forelse($attempts as $attempt)
            @php
                $passingScore = $attempt->exam?->passing_score ?? 0;
                $passed = ($attempt->score ?? 0) >= $passingScore;
                $percentage = ($attempt->total_score ?? 0) > 0
                    ? ($attempt->score / $attempt->total_score) * 100
                    : 0;
            @endphp

            <article class="grid gap-4 border-b border-slate-200 py-5 aiq-panel aiq-panel-interactive p-4
                            sm:grid-cols-[minmax(0,1fr)_auto_auto]
                            sm:items-center">
                <div>
                    <h2 class="font-bold text-slate-900">
                        {{ $attempt->exam?->title ?? 'Exam unavailable' }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $attempt->exam?->subject?->name ?? 'No subject' }}
                        ·
                        {{ $attempt->submitted_at?->format('M d, Y g:i A') ?? 'Date unavailable' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold text-slate-600">
                        {{ $attempt->score ?? 0 }} / {{ $attempt->total_score ?? 0 }}
                        ({{ number_format($percentage, 1) }}%)
                    </p>
                    <span class="text-xs font-bold {{ $passed ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $passed ? 'Passed' : 'Needs improvement' }}
                    </span>
                </div>

                <a
                    href="{{ route('student.exam.result', $attempt) }}"
                    class="text-sm font-bold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                    View result →
                </a>
            </article>
        @empty
            <div class="py-12 text-center aiq-panel">
                <p class="font-bold text-slate-700">No completed exams yet.</p>
                <p class="mt-1 text-sm text-slate-500">
                    Completed exams will appear here.
                </p>
            </div>
        @endforelse
    </div>

    <div>
        {{ $attempts->links() }}
    </div>
</div>
@endsection