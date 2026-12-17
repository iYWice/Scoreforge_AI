<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 18px; }
        h1 { margin: 0; color: #0f172a; font-size: 22px; }
        .subtitle { margin-top: 5px; color: #64748b; }
        .stats { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .stats td { border: 1px solid #e2e8f0; padding: 9px; }
        .stats td:first-child { width: 68%; background: #f8fafc; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #4f46e5; color: white; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        .footer { margin-top: 18px; color: #94a3b8; font-size: 10px; }
    </style>
</head>
<body>
    @include('reports.partials.pdf-header', ['reportTitle' => $title])

    <div class="header">
        <h1>{{ $title }}</h1>
        <div class="subtitle">{{ $subtitle }} · Generated {{ now()->format('F d, Y h:i A') }}</div>
    </div>

    <table class="stats">
        @foreach($stats as $label => $value)
            <tr><td>{{ $label }}</td><td>{{ is_numeric($value) ? number_format((float) $value, (float) $value === (float) round((float) $value) ? 0 : 1) : $value }}</td></tr>
        @endforeach
    </table>

    @if(!empty($tableHeaders) && !empty($tableRows))
        <table class="data">
            <thead><tr>@foreach($tableHeaders as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach($tableRows as $row)
                    <tr>@foreach($row as $value)<td>{{ $value }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Scoreforge AI</div>
</body>
</html>
