<?php $__env->startSection('title', 'Teacher Feedback'); ?>
<?php $__env->startSection('eyebrow', 'My Feedback'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-4xl space-y-6 aiq-teacher-feedback">
    <header class="aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <h1 class="text-2xl font-extrabold text-slate-950">Teacher Feedback</h1>
        <p class="mt-1 text-sm text-slate-500">
            Browse feedback from your teachers, filtered by class, subject, or teacher.
        </p>
    </header>

    <form method="GET" action="<?php echo e(route('student.feedback.index')); ?>" class="aiq-panel space-y-4 p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <label class="block text-sm font-semibold text-slate-700">
                Feedback type
                <select name="scope" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="all" <?php if(($filters['scope'] ?? 'all') === 'all'): echo 'selected'; endif; ?>>All feedback</option>
                    <option value="overall" <?php if(($filters['scope'] ?? '') === 'overall'): echo 'selected'; endif; ?>>Overall performance</option>
                    <option value="exam" <?php if(($filters['scope'] ?? '') === 'exam'): echo 'selected'; endif; ?>>Exam reviews</option>
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Teacher
                <select name="teacher_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All teachers</option>
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>" <?php if((string) ($filters['teacher_id'] ?? '') === (string) $teacher->id): echo 'selected'; endif; ?>>
                            <?php echo e(trim($teacher->fname.' '.$teacher->lname)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Class
                <select name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All classes</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($class->id); ?>" <?php if((string) ($filters['class_id'] ?? '') === (string) $class->id): echo 'selected'; endif; ?>>
                            <?php echo e($class->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Subject
                <select name="subject_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">All subjects</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($subject->id); ?>" <?php if((string) ($filters['subject_id'] ?? '') === (string) $subject->id): echo 'selected'; endif; ?>>
                            <?php echo e($subject->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>

            <label class="block text-sm font-semibold text-slate-700">
                Order
                <select name="sort" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="newest" <?php if($sort === 'newest'): echo 'selected'; endif; ?>>Newest first</option>
                    <option value="oldest" <?php if($sort === 'oldest'): echo 'selected'; endif; ?>>Oldest first</option>
                </select>
            </label>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="aiq-button aiq-button-primary rounded-xl px-4 py-2 text-sm font-semibold">
                Apply filters
            </button>
            <a href="<?php echo e(route('student.feedback.index')); ?>" class="text-sm font-semibold text-slate-600 hover:text-indigo-700">
                Clear filters
            </a>
            <p class="text-xs text-slate-500">Class and subject filters apply to exam reviews.</p>
        </div>
    </form>

    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $analyses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $analysis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wide text-indigo-600">
                    <?php if($analysis->scope === 'overall'): ?>
                        <span class="aiq-badge">Overall performance · all classes and subjects</span>
                    <?php else: ?>
                        <span class="aiq-badge"><?php echo e($analysis->attempt?->exam?->title ?? 'Exam review'); ?></span>
                        <?php
                            $exam = $analysis->attempt?->exam;
                            $subjectName = $exam?->offering?->subject?->name ?? $exam?->subject?->name;
                            $className = $exam?->offering?->schoolClass?->name ?? $exam?->class?->name;
                        ?>
                        <?php if($subjectName): ?>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600"><?php echo e($subjectName); ?></span>
                        <?php endif; ?>
                        <?php if($className): ?>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600"><?php echo e($className); ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">
                    <?php echo e($analysis->content); ?>

                </p>

                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                    <span>From <?php echo e(trim(($analysis->teacher?->fname ?? '').' '.($analysis->teacher?->lname ?? 'your teacher'))); ?></span>
                    <span>Sent <?php echo e($analysis->sent_at?->format('M d, Y g:i A')); ?></span>
                </div>

                <?php if($analysis->attempt): ?>
                    <a href="<?php echo e(route('student.exam.result', $analysis->attempt)); ?>"
                       class="mt-3 inline-flex items-center rounded-xl text-sm font-semibold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                        Open exam result →
                    </a>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 aiq-panel">
                Your teacher hasn’t sent feedback yet.
            </p>
        <?php endif; ?>
    </div>

    <?php echo e($analyses->links()); ?>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/student/feedback/index.blade.php ENDPATH**/ ?>