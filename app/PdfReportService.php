<?php

namespace App;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class PdfReportService
{
    /**
     * Render a table report using the shared PDF format.
     *
     * @param  array<int, string>  $tableHeaders
     * @param  array<int, array<int, mixed>>  $tableRows
     */
    public function renderTable(
        string $title,
        string $subtitle,
        array $tableHeaders,
        array $tableRows,
        string $filename
    ): Response {
        $html = view('reports.table', compact(
            'title',
            'subtitle',
            'tableHeaders',
            'tableRows'
        ))->render();

        $pdfCacheDirectory = storage_path('framework/cache/dompdf');
        File::ensureDirectoryExists($pdfCacheDirectory);

        $options = new Options;
        $options->set('isRemoteEnabled', false);
        $options->setTempDir($pdfCacheDirectory);
        $options->setFontCache($pdfCacheDirectory);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
        ]);
    }
}
