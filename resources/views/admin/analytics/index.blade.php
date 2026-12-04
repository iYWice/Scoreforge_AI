@extends('layouts.app')

@section('title', 'Admin Analytics | AI-Q')
@section('page-title', 'Academic Analytics')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-violet-50 p-5 shadow-sm sm:p-7 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-indigo-600">Analytics workspace</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">Academic performance</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Compare departments, classes, subjects, score distributions, and performance over time. All score charts use completed attempts and normalize each result to a percentage.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Export CSV</a>
            <a href="{{ route('admin.dashboard.export', array_merge(request()->query(), ['format' => 'pdf'])) }}" target="_blank" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Export PDF</a>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4">
            <h2 class="font-bold text-slate-900">Customize your report</h2>
            <p class="mt-1 text-sm text-slate-500">Combine any filters. The department comparison chart remains cross-department so you can compare departments while the other charts follow your selection.</p>
        </div>
        <form method="GET" action="{{ route('admin.analytics.index') }}" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Department</span>
                <select name="department_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All departments</option>
                    @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) ($filters['department_id'] ?? '') === (string) $department->id)>{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Class / section</span>
                <select name="class_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All classes</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected((string) ($filters['class_id'] ?? '') === (string) $class->id)>{{ $class->department_name ? $class->department_name.' · ' : '' }}{{ $class->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Subject</span>
                <select name="subject_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All subjects</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected((string) ($filters['subject_id'] ?? '') === (string) $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Student name or ID</span>
                <input type="search" name="student" value="{{ $filters['student'] ?? '' }}" placeholder="Search students" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Submitted from</span>
                <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Submitted to</span>
                <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Order student scores</span>
                <select name="sort" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="submitted" @selected(($filters['sort'] ?? 'submitted') === 'submitted')>Most recently submitted</option>
                    <option value="score_high" @selected(($filters['sort'] ?? '') === 'score_high')>Highest score first</option>
                    <option value="score_low" @selected(($filters['sort'] ?? '') === 'score_low')>Lowest score first</option>
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Apply filters</button>
                <a href="{{ route('admin.analytics.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section aria-label="Filtered analytics summary" class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
        @foreach([
            'Students with scores' => number_format($analytics->students_count),
            'Completed attempts' => number_format($analytics->attempts_count),
            'Classes with results' => number_format($analytics->classes_count),
            'Average score' => number_format((float) $analytics->average_percentage, 1).'% ',
            'Highest score' => number_format((float) $analytics->highest_percentage, 1).'% ',
            'Lowest score' => number_format((float) $analytics->lowest_percentage, 1).'% ',
        ] as $label => $value)
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-black tracking-tight text-slate-900">{{ $value }}</p>
        </article>
        @endforeach
    </section>

    <section aria-label="Analytics charts" class="grid gap-5 lg:grid-cols-2">
        @foreach([
            ['id' => 'adminDepartmentPerformanceChart', 'title' => 'Average score by department', 'description' => 'Normalized score averages across departments.', 'height' => 'h-72'],
            ['id' => 'adminDepartmentParticipationChart', 'title' => 'Students and attempts by department', 'description' => 'Compare unique students with completed attempts.', 'height' => 'h-72'],
            ['id' => 'adminClassPerformanceChart', 'title' => 'Average score by class', 'description' => 'Top 12 classes by average score in the selected scope.', 'height' => 'h-72'],
            ['id' => 'adminSubjectPerformanceChart', 'title' => 'Average score by subject', 'description' => 'Subject averages within the selected scope.', 'height' => 'h-72'],
            ['id' => 'adminScoreDistributionChart', 'title' => 'Score distribution', 'description' => 'Number of completed attempts within each score band.', 'height' => 'h-72'],
            ['id' => 'adminMonthlyTrendChart', 'title' => 'Monthly score trend', 'description' => 'Average normalized score by submission month.', 'height' => 'h-72'],
        ] as $chart)
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-bold text-slate-900">{{ $chart['title'] }}</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $chart['description'] }}</p>
            </div>
            <div class="relative {{ $chart['height'] }}">
                <canvas id="{{ $chart['id'] }}" role="img" aria-label="{{ $chart['title'] }}"></canvas>
                <p id="{{ $chart['id'] }}Empty" class="absolute inset-0 hidden items-center justify-center rounded-xl bg-slate-50 px-5 text-center text-sm text-slate-500">No completed scores are available for this selection yet.</p>
            </div>
        </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
            <h2 class="font-bold text-slate-900">Department comparison</h2>
            <p class="mt-1 text-xs text-slate-500">Department comparison applies your class, subject, student, and date filters while retaining all departments for side-by-side context.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Department</th><th class="px-4 py-3">Classes</th><th class="px-4 py-3">Students</th><th class="px-4 py-3">Attempts</th><th class="px-4 py-3">Average score</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($departmentComparisons as $department)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $department->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ number_format($department->classes_count) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ number_format($department->students_count) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ number_format($department->attempts_count) }}</td>
                        <td class="px-4 py-3 font-bold text-slate-800">{{ number_format($department->average_percentage, 1) }}%</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No departments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-4">
            <div>
                <h2 class="font-bold text-slate-900">Individual student scores</h2>
                <p class="mt-1 text-xs text-slate-500">Showing {{ $studentAttempts->firstItem() ?? 0 }}–{{ $studentAttempts->lastItem() ?? 0 }} of {{ number_format($studentAttempts->total()) }} completed attempts.</p>
            </div>
            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">{{ number_format($analytics->students_count) }} students</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Student</th><th class="px-4 py-3">Class / department</th><th class="px-4 py-3">Subject / exam</th><th class="px-4 py-3">Score</th><th class="px-4 py-3">Submitted</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($studentAttempts as $attempt)
                    @php
                        $percentage = ($attempt->total_score ?? 0) > 0
                            ? round(($attempt->score / $attempt->total_score) * 100, 1)
                            : null;
                    @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800">{{ trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')) ?: ($attempt->student?->student_id ?? 'Student #'.$attempt->student_id) }}</p>
                            <p class="text-xs text-slate-500">{{ $attempt->student?->student_id ?? 'No student ID' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700">{{ $attempt->exam?->class?->name ?? 'Class unavailable' }}</p>
                            <p class="text-xs text-slate-500">{{ $departments->firstWhere('id', $attempt->exam?->class?->department_id)?->name ?? 'Unassigned department' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700">{{ $attempt->exam?->subject?->name ?? 'Subject unavailable' }}</p>
                            <p class="text-xs text-slate-500">{{ $attempt->exam?->title ?? 'Exam unavailable' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-800">{{ $attempt->score ?? '—' }} / {{ $attempt->total_score ?? '—' }}</p>
                            <p class="text-xs text-slate-500">{{ $percentage === null ? 'Percentage unavailable' : number_format($percentage, 1).'% ' }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $attempt->submitted_at?->format('M j, Y g:i A') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No completed scores match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($studentAttempts->hasPages())
        <div class="border-t border-slate-200 px-5 py-3">{{ $studentAttempts->links() }}</div>
        @endif
    </section>
</div>

<div id="adminAnalyticsChartData" hidden data-charts="{{ json_encode($charts, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"></div>
@endsection
