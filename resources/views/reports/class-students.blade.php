<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $class->name }} Student Roster</title>
    <style>
        body { color: #1f2937; font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { margin-bottom: 4px; color: #312e81; font-size: 20px; }
        .class-meta { margin-bottom: 20px; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #d1d5db; text-align: left; }
        th { background: #eef2ff; color: #312e81; }
        tbody tr:nth-child(even) { background: #f9fafb; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => $class->name.' Student Roster'])

    <h1>{{ $class->name }} — Student Roster</h1>
    <p class="class-meta">Class code: {{ $class->class_code }} · Students: {{ $students->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->student_id ?: 'Not provided' }}</td>
                    <td>{{ trim($student->fname.' '.$student->lname) }}</td>
                    <td>{{ $student->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No students are enrolled in this roster.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>