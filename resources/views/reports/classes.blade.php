<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Classes Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .meta { color: #64748b; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef2ff; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => 'Class Management Report'])
    <h1>Class Management Report</h1>
    <div class="meta">Generated: {{ now()->format('M d, Y h:i A') }} · Total Classes: {{ $classes->count() }}</div>
    <table>
        <thead>
            <tr><th>Class</th><th>Code</th><th>Subject</th><th>Teacher</th><th>Students</th><th>Exams</th></tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
                <tr>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->class_code }}</td>
                    <td>{{ $class->subject?->name ?? 'Unassigned' }}</td>
                    <td>{{ trim(($class->teacher?->fname ?? '').' '.($class->teacher?->lname ?? '')) ?: 'Unassigned' }}</td>
                    <td>{{ $class->students_count }}</td>
                    <td>{{ $class->exams_count }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No classes found.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
