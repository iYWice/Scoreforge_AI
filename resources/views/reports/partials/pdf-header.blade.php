@php
    $logoPath = public_path('images/Aiq_logo.jpg');
    $logoDataUri = is_file($logoPath)
        ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($logoPath))
        : null;
@endphp

<style>
    @page {
        margin-top: 14mm;
        margin-right: 12mm;
        margin-bottom: 14mm;
        margin-left: 12mm;
    }

    thead {
        display: table-row-group;
    }

    .pdf-header {
        position: relative;
        width: 100%;
        height: 18mm;
        border-bottom: 2px solid #4f46e5;
        margin-bottom: 5mm;
        padding-bottom: 3mm;
    }

    .pdf-header-table {
        width: 100%;
        border: 0 !important;
        border-collapse: collapse;
    }

    .pdf-header-table td {
        border: 0 !important;
        padding: 0 !important;
        vertical-align: middle;
    }

    .pdf-header-logo {
        height: 12mm;
        width: auto;
    }

    .pdf-header-brand {
        color: #0f172a;
        font-size: 17px;
        font-weight: bold;
    }

    .pdf-header-title {
        color: #475569;
        font-size: 9px;
        text-align: right;
    }
</style>

<div class="pdf-header">
    <table class="pdf-header-table">
        <tr>
            <td style="width: 50%;">
                @if($logoDataUri)
                    <img class="pdf-header-logo" src="{{ $logoDataUri }}" alt="AI-Q">
                @else
                    <span class="pdf-header-brand">AI-Q</span>
                @endif
            </td>
            <td class="pdf-header-title">
                {{ $reportTitle ?? 'Scoreforge AI Report' }}<br>
                Exported {{ now()->format('M d, Y h:i A') }}
            </td>
        </tr>
    </table>
</div>
