<?php
    $logoPath = public_path('images/Aiq_logo.jpg');
    $logoDataUri = is_file($logoPath)
        ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($logoPath))
        : null;
?>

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
        height: 30mm;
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

    .pdf-header-brand-cell {
        width: 68%;
    }

    .pdf-header-brand-stack {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
    }

    .pdf-header-logo {
        height: 20mm;
        width: auto;
        display: block;
    }

    .pdf-header-brand-name {
        color: #0f172a;
        font-size: 11px;
        font-weight: bold;
        line-height: 1.25;
        letter-spacing: 0.3px;
        margin-top: 1mm;
        text-align: left;
        white-space: nowrap;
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
            <td class="pdf-header-brand-cell">
                <div class="pdf-header-brand-stack">
                    <?php if($logoDataUri): ?>
                        <img class="pdf-header-logo" src="<?php echo e($logoDataUri); ?>" alt="AI-Q">
                    <?php endif; ?>
                    <div class="pdf-header-brand-name">AI-Q: AN AI-DRIVEN EXAMINATION MANAGEMENT AND ANALYTICS SYSTEM</div>
                </div>
            </td>
            <td class="pdf-header-title">
                <?php echo e($reportTitle ?? 'Scoreforge AI Report'); ?><br>
                Exported <?php echo e(now()->format('M d, Y h:i A')); ?>

            </td>
        </tr>
    </table>
</div>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/partials/pdf-header.blade.php ENDPATH**/ ?>