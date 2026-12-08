

<?php $__env->startSection('title', 'Admin Overview | AI-Q'); ?>
<?php $__env->startSection('page-title', 'System Administration'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-indigo-600">System overview</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Welcome, <?php echo e(trim((auth()->user()->fname ?? '').' '.(auth()->user()->lname ?? '')) ?: 'Administrator'); ?></h1>
            <p class="mt-1 text-sm text-slate-500">Manage users, departments, classes, and examinations from one place.</p>
        </div>
        <a href="<?php echo e(route('admin.analytics.index')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
            Open analytics
            <span aria-hidden="true">→</span>
        </a>
    </section>

    <section aria-label="Platform totals" class="grid grid-cols-2 gap-4 lg:grid-cols-3">
        <?php $__currentLoopData = [
            'Total users' => $stats['users'],
            'Teachers' => $stats['teachers'],
            'Students' => $stats['students'],
            'Classes' => $stats['classes'],
            'Examinations' => $stats['exams'],
            'Exam attempts' => $stats['attempts'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500"><?php echo e($label); ?></p>
            <p class="mt-2 text-3xl font-bold text-slate-900"><?php echo e(number_format($value)); ?></p>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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