<?php $__env->startSection('title', 'Class Details | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Class Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 aiq-class-details-admin">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="<?php echo e(route('admin.classes.index')); ?>"
            class="text-sm font-medium text-indigo-600 aiq-button aiq-button-secondary">
            ← Back to Classes
        </a>

        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.classes.export.detail', [$class, 'format' => 'csv'])); ?>"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                Export CSV
            </a>
            <a href="<?php echo e(route('admin.classes.export.detail', [$class, 'format' => 'pdf'])); ?>" target="_blank"
                class="rounded-xl border border-slate-300 bg-slate-950 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                Export PDF
            </a>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
        <h1 class="text-2xl font-bold text-slate-900">
            <?php echo e($class->name); ?>

        </h1>

        <div class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
            <div>
                <p class="text-slate-500">Class Code</p>
                <p class="mt-1 w-fit font-mono font-semibold aiq-badge"><?php echo e($class->class_code); ?></p>
            </div>
            <div>
                <p class="text-slate-500">Subject</p>
                <p class="font-semibold">
                    <?php echo e($class->subject?->name ?? 'Unassigned'); ?>

                </p>
            </div>
            <div>
                <p class="text-slate-500">Teacher</p>
                <p class="font-semibold">
                    <?php echo e($class->teacher?->fname); ?>

                    <?php echo e($class->teacher?->lname); ?>

                </p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">

        <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Enrolled Students</h2>
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700 aiq-badge"><?php echo e($students->total()); ?></span>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex flex-wrap justify-between gap-2 border-b border-slate-100 py-3 last:border-0 aiq-panel-interactive">
                <span class="font-medium">
                    <?php echo e($student->fname); ?> <?php echo e($student->lname); ?>

                </span>
                <span class="text-sm text-slate-500">
                    <?php echo e($student->email); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 aiq-panel">No enrolled students.</p>
            <?php endif; ?>

            <div class="mt-4"><?php echo e($students->links()); ?></div>
        </div>

        <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold">Class Examinations</h2>
                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700 aiq-badge"><?php echo e($exams->count()); ?></span>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0 aiq-panel-interactive">
                <div>
                    <p class="font-medium"><?php echo e($exam->title); ?></p>
                    <p class="text-xs text-slate-500">
                        <?php echo e(ucfirst($exam->status)); ?> ·
                        <?php echo e($exam->attempts_count); ?> attempts
                    </p>
                </div>
                <a href="<?php echo e(route('admin.exams.show', $exam)); ?>"
                    class="text-sm font-semibold text-indigo-600 aiq-button aiq-button-secondary">
                    View
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 aiq-panel">No exams assigned to this class.</p>
            <?php endif; ?>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/classes/show.blade.php ENDPATH**/ ?>