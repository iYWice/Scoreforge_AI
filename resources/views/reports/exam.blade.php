<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $exam->title }} Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin: 14px 0 7px; }
        .meta { color: #64748b; margin-bottom: 12px; }
        .summary td { border: 1px solid #cbd5e1; padding: 7px; width: 20%; }
        .label { color: #64748b; display: block; font-size: 8px; }
        .value { font-size: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef2ff; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 4px; font-size: 8px; overflow-wrap: anywhere; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .right { text-align: right; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => $exam->title.' Report'])

    @php
        $percentages = $attempts->map(function ($attempt) {
            return ($attempt->total_score ?? 0) > 0
                ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                : 0;
        });
        $passedCount = $attempts->filter(fn ($attempt) => ($attempt->score ?? 0) >= ($exam->passing_score ?? PHP_INT_MAX))->count();
    @endphp
    <h1>{{ $exam->title }}</h1>
    <div class="meta">
        Exam Code: {{ $exam->exam_code }} · Subject: {{ $exam->subject?->name ?? 'Unassigned' }} · Status: {{ ucfirst($exam->status ?? 'Unknown') }}<br>
        Duration: {{ $exam->duration ? $exam->duration.' minutes' : 'Not set' }} · Passing Score: {{ $exam->passing_score ?? 'Not set' }} · Total Items: {{ $exam->total_items ?? 'Not set' }}<br>
        Availability: {{ $exam->opens_at?->format('M d, Y h:i A') ?? 'Immediate' }} to {{ $exam->closes_at?->format('M d, Y h:i A') ?? 'No deadline' }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }}
    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Completed</span><span class="value">{{ number_format($attempts->count()) }}</span></td>
            <td><span class="label">Passed</span><span class="value">{{ number_format($passedCount) }}</span></td>
            <td><span class="label">Failed</span><span class="value">{{ number_format($attempts->count() - $passedCount) }}</span></td>
            <td><span class="label">Average</span><span class="value">{{ $percentages->count() ? number_format($percentages->average(), 2).'%' : '—' }}</span></td>
            <td><span class="label">Highest</span><span class="value">{{ $percentages->count() ? number_format($percentages->max(), 2).'%' : '—' }}</span></td>
        </tr>
    </table>

    <h2>Student Results</h2>
    <table>
        <thead><tr><th>#</th><th>Student</th><th>Account ID</th><th class="right">Score</th><th class="right">Total</th><th class="right">Percentage</th><th>Status</th><th>Submitted At</th></tr></thead>
        <tbody>
            @forelse($attempts as $index => $attempt)
                @php
                    $percentage = ($attempt->total_score ?? 0) > 0 ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2) : 0;
                    $passed = ($attempt->score ?? 0) >= ($exam->passing_score ?? PHP_INT_MAX);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')) ?: 'Unknown Student' }}</td>
                    <td>{{ $attempt->student?->student_id ?? '—' }}</td>
                    <td class="right">{{ $attempt->score }}</td>
                    <td class="right">{{ $attempt->total_score }}</td>
                    <td class="right">{{ $percentage }}%</td>
                    <td>{{ $passed ? 'Passed' : 'Failed' }}</td>
                    <td>{{ $attempt->submitted_at?->format('M d, Y h:i A') ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No completed attempts.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>