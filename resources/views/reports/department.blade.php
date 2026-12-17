<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $department->name }} Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 15px; margin: 16px 0 8px; }
        .meta { color: #64748b; margin-bottom: 14px; }
        .summary td { border: 1px solid #cbd5e1; padding: 8px; width: 33.33%; }
        .label { color: #64748b; display: block; font-size: 9px; }
        .value { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th { background: #eef2ff; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; }
        tbody tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => $department->name.' Report'])

    <h1>{{ $department->name }}</h1>
    <div class="meta">
        Department Code: {{ $department->code }} · Status: {{ $department->is_active ? 'Active' : 'Inactive' }}<br>
        Generated: {{ now()->format('M d, Y h:i A') }}
    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Assigned Teachers</span><span class="value">{{ number_format($teachers->count()) }}</span></td>
            <td><span class="label">Assigned Sections</span><span class="value">{{ number_format($sections->count()) }}</span></td>
            <td><span class="label">Report Scope</span><span class="value">Department</span></td>
        </tr>
    </table>

    <h2>Assigned Teachers</h2>
    <table>
        <thead><tr><th>#</th><th>Name</th><th>Account ID</th><th>Email</th></tr></thead>
        <tbody>
            @forelse($teachers as $index => $teacher)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ trim($teacher->fname.' '.$teacher->lname) }}</td>
                    <td>{{ $teacher->teacher_id ?? '—' }}</td>
                    <td>{{ $teacher->email }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No assigned teachers.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Assigned Sections</h2>
    <table>
        <thead><tr><th>#</th><th>Section</th><th>Section Code</th></tr></thead>
        <tbody>
            @forelse($sections as $index => $section)
                <tr><td>{{ $index + 1 }}</td><td>{{ $section->name }}</td><td>{{ $section->class_code }}</td></tr>
            @empty
                <tr><td colspan="3">No assigned sections.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>