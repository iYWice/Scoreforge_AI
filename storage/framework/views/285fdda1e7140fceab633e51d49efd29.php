<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo e($title); ?></title>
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
    <?php echo $__env->make('reports.partials.pdf-header', ['reportTitle' => $title], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <h1><?php echo e($title); ?></h1>
    <p class="subtitle"><?php echo e($subtitle); ?> · Generated <?php echo e(now()->format('M d, Y h:i A')); ?></p>

    <table>
        <thead>
            <tr>
                <?php $__currentLoopData = $tableHeaders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $header): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($header); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $tableRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td><?php echo e($value); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="<?php echo e(count($tableHeaders)); ?>">No records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/table.blade.php ENDPATH**/ ?>