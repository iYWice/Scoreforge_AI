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
    <?php echo $__env->make('reports.partials.pdf-header', ['reportTitle' => 'Class Management Report'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <h1>Class Management Report</h1>
    <div class="meta">Generated: <?php echo e(now()->format('M d, Y h:i A')); ?> · Total Classes: <?php echo e($classes->count()); ?></div>
    <table>
        <thead>
            <tr><th>Class</th><th>Code</th><th>Subject</th><th>Teacher</th><th>Students</th><th>Exams</th></tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($class->name); ?></td>
                    <td><?php echo e($class->class_code); ?></td>
                    <td><?php echo e($class->subject?->name ?? 'Unassigned'); ?></td>
                    <td><?php echo e(trim(($class->teacher?->fname ?? '').' '.($class->teacher?->lname ?? '')) ?: 'Unassigned'); ?></td>
                    <td><?php echo e($class->students_count); ?></td>
                    <td><?php echo e($class->exams_count); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6">No classes found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/classes.blade.php ENDPATH**/ ?>