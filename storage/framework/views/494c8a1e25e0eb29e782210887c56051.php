<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI-Q System Summary</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 22px; margin-bottom: 4px; }
        h2 { font-size: 15px; margin: 16px 0 8px; }
        .meta { color: #64748b; margin-bottom: 14px; }
        .summary-grid { width: 100%; margin-bottom: 12px; }
        .summary-grid td { border: 1px solid #cbd5e1; padding: 8px; width: 25%; }
        .label { color: #64748b; display: block; font-size: 9px; }
        .value { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        th { background: #eef2ff; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .right { text-align: right; }
        .chart-report { margin-bottom: 10px; }
        .chart-report h2, .chart-description { page-break-after: avoid; }
        .chart-description { color: #64748b; margin: -4px 0 7px; }
    </style>
</head>
<body>
    <?php echo $__env->make('reports.partials.pdf-header', ['reportTitle' => 'AI-Q System Summary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <h1>AI-Q System Summary</h1>
    <div class="meta">
        Report generated: <?php echo e(now()->format('M d, Y h:i A')); ?><br>
        Scope: <?php echo e(collect($filters ?? [])->filter()->isNotEmpty() ? 'Filtered results' : 'All completed exam attempts'); ?>

    </div>

    <?php
        $filterLabels = [
            'department_id' => 'Department', 'class_id' => 'Class', 'subject_id' => 'Subject',
            'date_from' => 'Date From', 'date_to' => 'Date To', 'student' => 'Student', 'sort' => 'Sort',
        ];
    ?>
    <?php if(collect($filters ?? [])->filter()->isNotEmpty()): ?>
        <h2>Applied Filters</h2>
        <table>
            <thead><tr><th>Filter</th><th>Value</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(filled($value)): ?>
                        <tr><td><?php echo e($filterLabels[$key] ?? ucfirst(str_replace('_', ' ', $key))); ?></td><td><?php echo e($value); ?></td></tr>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Analytics Overview</h2>
    <table class="summary-grid">
        <tr>
            <td><span class="label">Completed Attempts</span><span class="value"><?php echo e(number_format($analytics->attempts_count)); ?></span></td>
            <td><span class="label">Students</span><span class="value"><?php echo e(number_format($analytics->students_count)); ?></span></td>
            <td><span class="label">Classes</span><span class="value"><?php echo e(number_format($analytics->classes_count)); ?></span></td>
            <td><span class="label">Average Score</span><span class="value"><?php echo e(number_format($analytics->average_percentage, 0)); ?>%</span></td>
        </tr>
        <tr>
            <td><span class="label">Highest Score</span><span class="value"><?php echo e(number_format($analytics->highest_percentage, 0)); ?>%</span></td>
            <td><span class="label">Lowest Score</span><span class="value"><?php echo e(number_format($analytics->lowest_percentage, 0)); ?>%</span></td>
            <td colspan="2"><span class="label">Report Type</span><span class="value">System Analytics</span></td>
        </tr>
    </table>

    <h2>Chart Data Summary</h2>
    <?php $__currentLoopData = $reportCharts ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <section class="chart-report">
            <h2><?php echo e($chart['title']); ?></h2>
            <p class="chart-description"><?php echo e($chart['description']); ?> <?php echo e(count($chart['labels'])); ?> categories and <?php echo e(count($chart['rows'])); ?> labeled data points are included.</p>
            <table>
                <thead><tr><th>Category</th><th>Measure</th><th class="right">Value</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $chart['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($row['category']); ?></td>
                            <td><?php echo e($row['metric']); ?></td>
                            <td class="right"><?php echo e(number_format((float) $row['value'], $row['unit'] === '%' ? 0 : 0)); ?><?php echo e($row['unit']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3">No chart data is available for this selection.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <h2>System Totals</h2>
    <table>
        <thead><tr><th>Metric</th><th class="right">Value</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($metric); ?></td><td class="right"><?php echo e(number_format((float) $value, str_contains(strtolower($metric), 'score') ? 0 : 0)); ?><?php echo e(str_contains(strtolower($metric), 'score') ? '%' : ''); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/system.blade.php ENDPATH**/ ?>