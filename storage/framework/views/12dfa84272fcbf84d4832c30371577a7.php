

<?php $__env->startSection('title', 'Admin Overview | AI-Q'); ?>
<?php $__env->startSection('page-title', 'System Administration'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="relative overflow-hidden rounded-2xl border border-slate-800 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-5 shadow-xl shadow-slate-200/60 sm:p-6">
        <div class="absolute -right-16 -top-20 h-48 w-48 rounded-full border border-white/10"></div>
        <div class="relative flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-indigo-300">System overview</p>
                <h1 class="mt-1 text-2xl font-bold text-white">Welcome, <?php echo e(trim((auth()->user()->fname ?? '').' '.(auth()->user()->lname ?? '')) ?: 'Administrator'); ?></h1>
                <p class="mt-1 text-sm text-slate-300">Manage users, departments, classes, and examinations from one place.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('admin.dashboard.export', ['format' => 'pdf'])); ?>" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">PDF</a>
                <button type="button" data-dashboard-excel-url="<?php echo e(route('admin.dashboard.export', ['format' => 'xlsx'])); ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700">Excel</button>
                <a href="<?php echo e(route('admin.analytics.index')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                    Open analytics
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <section aria-label="Platform overview" class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-5">
        <?php $__currentLoopData = [
            ['label' => 'Total users', 'value' => number_format($stats['users']), 'detail' => 'Registered accounts'],
            ['label' => 'Teachers', 'value' => number_format($stats['teachers']), 'detail' => 'Active instructors'],
            ['label' => 'Students', 'value' => number_format($stats['students']), 'detail' => 'Enrolled learners'],
            ['label' => 'Departments', 'value' => number_format($overview['departments']), 'detail' => 'Academic units'],
            ['label' => 'Classes', 'value' => number_format($stats['classes']), 'detail' => 'Managed sections'],
            ['label' => 'Subjects', 'value' => number_format($overview['subjects']), 'detail' => 'Learning areas'],
            ['label' => 'Examinations', 'value' => number_format($stats['exams']), 'detail' => 'All assessments'],
            ['label' => 'Published', 'value' => number_format($overview['published_exams']), 'detail' => 'Available now'],
            ['label' => 'Completed', 'value' => number_format($overview['completed_attempts']), 'detail' => 'Submitted attempts'],
            ['label' => 'Average score', 'value' => number_format($overview['average_percentage'], 1).'%', 'detail' => 'Across completed exams'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-400"><?php echo e($card['label']); ?></p>
            <p class="mt-3 text-3xl font-black tracking-tight text-slate-950"><?php echo e($card['value']); ?></p>
            <p class="mt-2 text-xs font-medium text-slate-500"><?php echo e($card['detail']); ?></p>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section aria-label="Assessment health" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-emerald-700">Pass rate</p>
            <p class="mt-2 text-3xl font-black text-emerald-950"><?php echo e(number_format($overview['pass_rate'], 1)); ?>%</p>
            <p class="mt-1 text-xs text-emerald-700">Completed attempts meeting passing scores</p>
        </article>
        <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-amber-700">Ongoing attempts</p>
            <p class="mt-2 text-3xl font-black text-amber-950"><?php echo e(number_format($overview['ongoing_attempts'])); ?></p>
            <p class="mt-1 text-xs text-amber-700">Examinations currently in progress</p>
        </article>
        <article class="rounded-2xl border border-indigo-100 bg-indigo-50 p-5">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-indigo-700">Active students</p>
            <p class="mt-2 text-3xl font-black text-indigo-950"><?php echo e(number_format($overview['active_students'])); ?></p>
            <p class="mt-1 text-xs text-indigo-700">Students with at least one attempt</p>
        </article>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Recent accounts</h2>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Manage users</a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">
                <div class="min-w-0">
                    <p class="truncate font-medium text-slate-900"><?php echo e(trim(($user->fname ?? '').' '.($user->lname ?? '')) ?: ($user->student_id ?? $user->teacher_id ?? 'Account #'.$user->id)); ?></p>
                    <p class="truncate text-xs text-slate-500"><?php echo e($user->email); ?></p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold capitalize text-slate-600"><?php echo e($user->role); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">No accounts found.</p>
            <?php endif; ?>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-semibold text-slate-900">Recent examinations</h2>
                <a href="<?php echo e(route('admin.exams.index')); ?>" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Manage exams</a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $recentExams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">
                <div class="min-w-0">
                    <p class="truncate font-medium text-slate-900"><?php echo e($exam->title); ?></p>
                    <p class="truncate text-xs text-slate-500"><?php echo e(trim(($exam->teacher?->fname ?? '').' '.($exam->teacher?->lname ?? '')) ?: 'Teacher unavailable'); ?></p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold capitalize text-slate-600"><?php echo e($exam->status); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500">No examinations found.</p>
            <?php endif; ?>
        </article>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>