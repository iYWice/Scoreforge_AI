<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo e($title); ?></title>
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
    <?php echo $__env->make('reports.partials.pdf-header', ['reportTitle' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="header">
        <h1><?php echo e($title); ?></h1>
        <div class="subtitle"><?php echo e($subtitle); ?> · Generated <?php echo e(now()->format('F d, Y h:i A')); ?></div>
    </div>

    <table class="stats">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($label); ?></td><td><?php echo e(is_numeric($value) ? number_format((float) $value, (float) $value === (float) round((float) $value) ? 0 : 1) : $value); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

    <?php if(!empty($tableHeaders) && !empty($tableRows)): ?>
        <table class="data">
            <thead><tr><?php $__currentLoopData = $tableHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($header); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
            <tbody>
                <?php $__currentLoopData = $tableRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($value); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="footer">Scoreforge AI</div>
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/dashboard.blade.php ENDPATH**/ ?>