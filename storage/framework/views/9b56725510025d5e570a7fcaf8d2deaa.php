<?php $__env->startSection('title', 'Exam Details | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Exam Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 aiq-exam-details-admin">

    <a href="<?php echo e(route('admin.exams.index')); ?>"
        class="text-sm font-medium text-indigo-600 aiq-button aiq-button-secondary">
        ← Back to Exams
    </a>

    <div class="rounded-xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
        <h1 class="text-2xl font-bold"><?php echo e($exam->title); ?></h1>

        <div class="mt-5 grid gap-4 text-sm sm:grid-cols-3">
            <div>
                <p class="text-slate-500">Exam Code</p>
                <p class="mt-1 w-fit font-mono font-semibold aiq-badge"><?php echo e($exam->exam_code); ?></p>
            </div>
            <div>
                <p class="text-slate-500">Status</p>
                <p class="mt-1 w-fit font-semibold capitalize aiq-badge"><?php echo e($exam->status); ?></p>
            </div>
            <div>
                <p class="text-slate-500">Subject</p>
                <p class="font-semibold">
                    <?php echo e($exam->subject?->name ?? 'Unassigned'); ?>

                </p>
            </div>
            <div>
                <p class="text-slate-500">Teacher</p>
                <p class="font-semibold">
                    <?php echo e($exam->teacher?->fname); ?>

                    <?php echo e($exam->teacher?->lname); ?>

                </p>
            </div>
            <div>
                <p class="text-slate-500">Questions</p>
                <p class="font-semibold"><?php echo e($exam->questions_count); ?></p>
            </div>
            <div>
                <p class="text-slate-500">Attempts</p>
                <p class="font-semibold"><?php echo e($exam->attempts_count); ?></p>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
        <h2 class="mb-4 text-lg font-bold">Questions</h2>

        <?php $__empty_1 = true; $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="border-b border-slate-100 py-4 last:border-0 aiq-panel-interactive">
            <div class="flex items-start justify-between gap-4">
                <p class="font-medium">
                    <?php echo e($index + 1); ?>. <?php echo e($question->question_text); ?>

                </p>
                <span class="shrink-0 text-xs capitalize text-slate-500 aiq-badge">
                    <?php echo e(str_replace('_', ' ', $question->question_type)); ?>

                </span>
            </div>

            <?php if($question->options->isNotEmpty()): ?>
            <div class="mt-3 space-y-1 pl-5 text-sm text-slate-600">
                <?php $__currentLoopData = $question->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($option->option_text); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>

            <p class="mt-3 text-sm text-emerald-700 aiq-alert aiq-alert-success">
                Correct Answer: <?php echo e($question->correct_answer); ?>

            </p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="rounded-xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 aiq-panel">
            No questions added to this exam.
        </p>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/exams/show.blade.php ENDPATH**/ ?>