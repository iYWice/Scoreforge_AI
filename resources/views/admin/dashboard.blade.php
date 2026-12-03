@extends('layouts.app')

@section('title', 'Admin Dashboard | AI-Q')
@section('page-title', 'System Administration')

@section('content')

<div class="space-y-6 aiq-admin-dashboard">

    <section class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Name</p>
            <p class="mt-1 text-sm font-bold text-slate-800">{{ trim(auth()->user()->fname.' '.auth()->user()->lname) ?: auth()->user()->name }}</p>
        </div>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">ID</p>
            <p class="mt-1 text-sm font-bold text-slate-800">{{ auth()->id() }}</p>
        </div>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Department</p>
            <p class="mt-1 text-sm font-bold text-slate-800">ADMIN</p>
        </div>
    </section>

    <div class="flex flex-wrap items-end justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">System Overview</h1>
            <p class="mt-1 text-sm text-slate-500">Monitor and manage the AI-Q examination platform.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard.export', ['format' => 'csv']) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700">CSV report</a>
            <a href="{{ route('admin.dashboard.export', ['format' => 'pdf']) }}" target="_blank" class="rounded-xl bg-slate-950 px-4 py-2.5 text-xs font-bold text-white">PDF report</a>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">

        @foreach ([
        'Total Users' => $stats['users'],
        'Teachers' => $stats['teachers'],
        'Students' => $stats['students'],
        'Classes' => $stats['classes'],
        'Examinations' => $stats['exams'],
        'Exam Attempts' => $stats['attempts'],
        ] as $label => $value)

        <div class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ number_format($value) }}
            </p>
        </div>

        @endforeach

    </div>

    <div class="grid gap-6 lg:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
            <h2 class="mb-4 font-semibold text-slate-900">
                Recent Accounts
            </h2>

            @forelse($recentUsers as $user)
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0 aiq-panel-interactive">
                <div>
                    <p class="font-medium text-slate-900">
                        {{ $user->fname }} {{ $user->lname }}
                    </p>
                    <p class="text-xs text-slate-500">
                        {{ $user->email }}
                    </p>
                    @if($user->role !== 'admin')
                    <p class="mt-1 text-xs font-bold text-indigo-600">
                        Account ID: {{ $user->role === 'teacher' ? ($user->teacher_id ?? '—') : ($user->student_id ?? '—') }}
                    </p>
                    @endif
                </div>
                <span class="text-sm capitalize text-slate-500 aiq-badge">
                    {{ $user->role }}
                </span>
            </div>
            @empty
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 aiq-panel">No accounts found.</p>
            @endforelse
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
            <h2 class="mb-4 font-semibold text-slate-900">
                Recent Examinations
            </h2>

            @forelse($recentExams as $exam)
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0 aiq-panel-interactive">
                <div>
                    <p class="font-medium text-slate-900">
                        {{ $exam->title }}
                    </p>
                    <p class="text-xs text-slate-500">
                        {{ $exam->teacher?->fname }}
                        {{ $exam->teacher?->lname }}
                    </p>
                </div>

                <span class="text-sm capitalize text-slate-500 aiq-badge">
                    {{ $exam->status }}
                </span>
            </div>
            @empty
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 aiq-panel">No examinations found.</p>
            @endforelse
        </div>

    </div>

</div>

@endsection