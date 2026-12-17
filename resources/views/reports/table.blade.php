<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 10px; }
        h1 { margin: 0 0 4px; color: #0f172a; font-size: 20px; }
        .subtitle { margin: 0 0 12px; color: #64748b; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef2ff; color: #312e81; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; }
        tr { page-break-inside: avoid; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .right { text-align: right; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => $title])

    <h1>{{ $title }}</h1>
    <p class="subtitle">{{ $subtitle }} · Generated {{ now()->format('M d, Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                @foreach($tableHeaders as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($tableRows as $row)
                <tr>
                    @foreach($row as $value)
                        <td>{{ $value }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($tableHeaders) }}">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
