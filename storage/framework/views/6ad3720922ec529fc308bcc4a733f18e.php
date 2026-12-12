

<?php $__env->startSection('title', 'Admin Analytics | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Academic Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-violet-50 p-5 shadow-sm sm:p-7 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-indigo-600">Analytics workspace</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">Academic performance</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Compare departments, classes, subjects, score distributions, and performance over time. All score charts use completed attempts and normalize each result to a percentage.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.dashboard.export', array_merge(request()->query(), ['format' => 'csv']))); ?>" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Export CSV</a>
            <a href="<?php echo e(route('admin.dashboard.export', array_merge(request()->query(), ['format' => 'pdf']))); ?>" target="_blank" class="rounded-xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Export PDF</a>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4">
            <h2 class="font-bold text-slate-900">Customize your report</h2>
            <p class="mt-1 text-sm text-slate-500">Combine any filters. The department comparison chart remains cross-department so you can compare departments while the other charts follow your selection.</p>
        </div>
        <form method="GET" action="<?php echo e(route('admin.analytics.index')); ?>" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Department</span>
                <select name="department_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All departments</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($department->id); ?>" <?php if((string) ($filters['department_id'] ?? '') === (string) $department->id): echo 'selected'; endif; ?>><?php echo e($department->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Class / section</span>
                <select name="class_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All classes</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($class->id); ?>" <?php if((string) ($filters['class_id'] ?? '') === (string) $class->id): echo 'selected'; endif; ?>><?php echo e($class->department_name ? $class->department_name.' · ' : ''); ?><?php echo e($class->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Subject</span>
                <select name="subject_id" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="">All subjects</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($subject->id); ?>" <?php if((string) ($filters['subject_id'] ?? '') === (string) $subject->id): echo 'selected'; endif; ?>><?php echo e($subject->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Student name or ID</span>
                <input type="search" name="student" value="<?php echo e($filters['student'] ?? ''); ?>" placeholder="Search students" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Submitted from</span>
                <input type="date" name="date_from" value="<?php echo e($filters['date_from'] ?? ''); ?>" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Submitted to</span>
                <input type="date" name="date_to" value="<?php echo e($filters['date_to'] ?? ''); ?>" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
            </label>
            <label class="space-y-1 text-xs font-bold text-slate-600">
                <span>Order student scores</span>
                <select name="sort" class="w-full rounded-xl border-slate-300 text-sm font-medium text-slate-800">
                    <option value="submitted" <?php if(($filters['sort'] ?? 'submitted') === 'submitted'): echo 'selected'; endif; ?>>Most recently submitted</option>
                    <option value="score_high" <?php if(($filters['sort'] ?? '') === 'score_high'): echo 'selected'; endif; ?>>Highest score first</option>
                    <option value="score_low" <?php if(($filters['sort'] ?? '') === 'score_low'): echo 'selected'; endif; ?>>Lowest score first</option>
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Apply filters</button>
                <a href="<?php echo e(route('admin.analytics.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section aria-label="Filtered analytics summary" class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
        <?php $__currentLoopData = [
            'Students with scores' => number_format($analytics->students_count),
            'Completed attempts' => number_format($analytics->attempts_count),
            'Classes with results' => number_format($analytics->classes_count),
            'Average score' => number_format((float) $analytics->average_percentage, 1).'% ',
            'Highest score' => number_format((float) $analytics->highest_percentage, 1).'% ',
            'Lowest score' => number_format((float) $analytics->lowest_percentage, 1).'% ',
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <p class="text-xs font-semibold text-slate-500"><?php echo e($label); ?></p>
            <p class="mt-2 text-2xl font-black tracking-tight text-slate-900"><?php echo e($value); ?></p>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section aria-label="Analytics charts" class="grid gap-5 lg:grid-cols-2">
        <?php $__currentLoopData = [
            ['id' => 'adminDepartmentPerformanceChart', 'title' => 'Average score by department', 'description' => 'Normalized score averages across departments.', 'height' => 'h-72'],
            ['id' => 'adminDepartmentParticipationChart', 'title' => 'Students and attempts by department', 'description' => 'Compare unique students with completed attempts.', 'height' => 'h-72'],
            ['id' => 'adminClassPerformanceChart', 'title' => 'Average score by class', 'description' => 'Top 12 classes by average score in the selected scope.', 'height' => 'h-72'],
            ['id' => 'adminSubjectPerformanceChart', 'title' => 'Average score by subject', 'description' => 'Subject averages within the selected scope.', 'height' => 'h-72'],
            ['id' => 'adminScoreDistributionChart', 'title' => 'Score distribution', 'description' => 'Number of completed attempts within each score band.', 'height' => 'h-72'],
            ['id' => 'adminMonthlyTrendChart', 'title' => 'Monthly score trend', 'description' => 'Average normalized score by submission month.', 'height' => 'h-72'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-bold text-slate-900"><?php echo e($chart['title']); ?></h2>
                <p class="mt-1 text-xs text-slate-500"><?php echo e($chart['description']); ?></p>
            </div>
            <div class="relative <?php echo e($chart['height']); ?>">
                <canvas id="<?php echo e($chart['id']); ?>" role="img" aria-label="<?php echo e($chart['title']); ?>"></canvas>
                <p id="<?php echo e($chart['id']); ?>Empty" class="absolute inset-0 hidden items-center justify-center rounded-xl bg-slate-50 px-5 text-center text-sm text-slate-500">No completed scores are available for this selection yet.</p>
            </div>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 bg-slate-50 px-5 py-4">
            <h2 class="font-bold text-slate-900">Department comparison</h2>
            <p class="mt-1 text-xs text-slate-500">Department comparison applies your class, subject, student, and date filters while retaining all departments for side-by-side context.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Department</th><th class="px-4 py-3">Classes</th><th class="px-4 py-3">Students</th><th class="px-4 py-3">Attempts</th><th class="px-4 py-3">Average score</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $departmentComparisons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-800"><?php echo e($department->name); ?></td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e(number_format($department->classes_count)); ?></td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e(number_format($department->students_count)); ?></td>
                        <td class="px-4 py-3 text-slate-600"><?php echo e(number_format($department->attempts_count)); ?></td>
                        <td class="px-4 py-3 font-bold text-slate-800"><?php echo e(number_format($department->average_percentage, 1)); ?>%</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No departments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-5 py-4">
            <div>
                <h2 class="font-bold text-slate-900">Individual student scores</h2>
                <p class="mt-1 text-xs text-slate-500">Showing <?php echo e($studentAttempts->firstItem() ?? 0); ?>–<?php echo e($studentAttempts->lastItem() ?? 0); ?> of <?php echo e(number_format($studentAttempts->total())); ?> completed attempts.</p>
            </div>
            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700"><?php echo e(number_format($analytics->students_count)); ?> students</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-white text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Student</th><th class="px-4 py-3">Class / department</th><th class="px-4 py-3">Subject / exam</th><th class="px-4 py-3">Score</th><th class="px-4 py-3">Submitted</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $studentAttempts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attempt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $percentage = ($attempt->total_score ?? 0) > 0
                            ? round(($attempt->score / $attempt->total_score) * 100, 1)
                            : null;
                    ?>
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800"><?php echo e(trim(($attempt->student?->fname ?? '').' '.($attempt->student?->lname ?? '')) ?: ($attempt->student?->student_id ?? 'Student #'.$attempt->student_id)); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($attempt->student?->student_id ?? 'No student ID'); ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700"><?php echo e($attempt->exam?->class?->name ?? 'Class unavailable'); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($departments->firstWhere('id', $attempt->exam?->class?->department_id)?->name ?? 'Unassigned department'); ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-700"><?php echo e($attempt->exam?->subject?->name ?? 'Subject unavailable'); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($attempt->exam?->title ?? 'Exam unavailable'); ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-800"><?php echo e($attempt->score ?? '—'); ?> / <?php echo e($attempt->total_score ?? '—'); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($percentage === null ? 'Percentage unavailable' : number_format($percentage, 1).'% '); ?></p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?php echo e($attempt->submitted_at?->format('M j, Y g:i A') ?? '—'); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No completed scores match these filters.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($studentAttempts->hasPages()): ?>
        <div class="border-t border-slate-200 px-5 py-3"><?php echo e($studentAttempts->links()); ?></div>
        <?php endif; ?>
    </section>
</div>

<div id="adminAnalyticsChartData" hidden data-charts="<?php echo e(json_encode($charts, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)); ?>"></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/analytics/index.blade.php ENDPATH**/ ?>