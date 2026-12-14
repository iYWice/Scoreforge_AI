<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Teacher Performance Analytics Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin: 14px 0 7px; }
        .meta { color: #64748b; margin-bottom: 12px; }
        .summary td { border: 1px solid #cbd5e1; padding: 7px; width: 20%; }
        .label { color: #64748b; display: block; font-size: 8px; }
        .value { font-size: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eef2ff; text-align: left; }
        th, td { border: 1px solid #cbd5e1; padding: 4px; font-size: 8px; overflow-wrap: anywhere; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <?php
        $percentages = $attempts->map(fn ($attempt) => ($attempt->total_score ?? 0) > 0
            ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
            : 0);
        $passedCount = $attempts->filter(fn ($attempt) => ($attempt->score ?? 0) >= ($attempt->exam->passing_score ?? PHP_INT_MAX))->count();
    ?>

    <h1>Performance Analytics</h1>
    <div class="meta">
        Teacher Report · Generated: <?php echo e(now()->format('M d, Y h:i A')); ?>

    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Completed Attempts</span><span class="value"><?php echo e(number_format($attempts->count())); ?></span></td>
            <td><span class="label">Students</span><span class="value"><?php echo e(number_format($attempts->pluck('student_id')->unique()->count())); ?></span></td>
            <td><span class="label">Passed</span><span class="value"><?php echo e(number_format($passedCount)); ?></span></td>
            <td><span class="label">Average</span><span class="value"><?php echo e($percentages->count() ? number_format($percentages->average(), 2).'%' : '—'); ?></span></td>
            <td><span class="label">Highest</span><span class="value"><?php echo e($percentages->count() ? number_format($percentages->max(), 2).'%' : '—'); ?></span></td>
        </tr>
    </table>

    <h2>Student Results</h2>
    <table>
        <thead><tr><th>#</th><th>Student</th><th>Exam</th><th>Subject</th><th class="right">Score</th><th class="right">Total</th><th class="right">Percentage</th><th>Status</th><th>Submitted At</th></tr></thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $attempts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attempt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $percentage = ($attempt->total_score ?? 0) > 0 ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2) : 0;
                    $passed = ($attempt->score ?? 0) >= ($attempt->exam->passing_score ?? PHP_INT_MAX);
                ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e(trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')) ?: 'Unknown Student'); ?></td>
                    <td><?php echo e($attempt->exam?->title ?? '—'); ?></td>
                    <td><?php echo e($attempt->exam?->subject?->name ?? '—'); ?></td>
                    <td class="right"><?php echo e($attempt->score); ?></td>
                    <td class="right"><?php echo e($attempt->total_score); ?></td>
                    <td class="right"><?php echo e($percentage); ?>%</td>
                    <td><?php echo e($passed ? 'Passed' : 'Failed'); ?></td>
                    <td><?php echo e($attempt->submitted_at?->format('M d, Y h:i A') ?? '—'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9">No completed attempts.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/reports/teacher-analytics.blade.php ENDPATH**/ ?>