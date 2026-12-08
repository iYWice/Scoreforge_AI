<?php $__env->startSection('title', $class->name); ?>
<?php $__env->startSection('eyebrow', 'Class Workspace'); ?>

<?php $__env->startSection('content'); ?>

<div class="space-y-8 aiq-class-details">

    <a
        href="<?php echo e(route('student.classes.index')); ?>"
        class="inline-flex items-center gap-2
               text-xs font-bold text-slate-400
               transition hover:text-indigo-600 aiq-button aiq-button-secondary">
        ← My Classes
    </a>


    
    <section
        class="flex flex-col gap-6
               border-b border-slate-200 pb-7
               lg:flex-row lg:items-end lg:justify-between aiq-panel aiq-panel-interactive p-5 sm:p-6">

        <div>
            <p class="text-[10px] font-extrabold uppercase
                      tracking-[0.2em] text-indigo-600">
                <?php echo e($class->subject?->name ?? 'Subject'); ?>

            </p>

            <h2 class="mt-2 text-3xl font-black
                       tracking-[-0.05em] text-slate-950">
                <?php echo e($class->name); ?>

            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Teacher:
                <span class="font-semibold text-slate-700">
                    <?php echo e($class->teacher?->fname); ?>

                    <?php echo e($class->teacher?->lname); ?>

                </span>
            </p>
        </div>


        <div>
            <p class="text-[10px] font-bold uppercase
                      tracking-wider text-slate-400">
                Class Code
            </p>

            <p class="mt-1 inline-flex rounded-xl bg-indigo-50 px-3 py-2 font-mono text-lg font-black
                      tracking-[0.18em] text-indigo-800 aiq-badge">
                <?php echo e($class->class_code); ?>

            </p>
        </div>

    </section>

<section>
    <h3 class="text-xl font-extrabold text-slate-950">My Subjects</h3>
    <p class="mt-1 text-sm text-slate-500">
        Subjects your teacher assigned to you in this class.
    </p>

    <!-- <form method="POST" action="<?php echo e(route('student.classes.offerings.update', $class)); ?>" class="mt-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="grid gap-4 md:grid-cols-2">
        <?php $__empty_1 = true; $__currentLoopData = $class->classSubjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offering): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <label class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="offering_ids[]" value="<?php echo e($offering->id); ?>" <?php echo e($offering->students->contains(auth()->id()) ? 'checked' : ''); ?> class="mt-1 rounded text-indigo-600">
                    <div>
                        <h4 class="font-bold text-slate-900"><?php echo e($offering->subject->name); ?></h4>
                        <p class="mt-2 text-sm text-slate-600">EDP Code: <span class="font-mono"><?php echo e($offering->edp_code); ?></span></p>
                        <p class="mt-1 text-sm text-slate-600">Schedule: <?php echo e($offering->schedule); ?></p>
                    </div>
                </div>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-xl border border-dashed border-slate-300 bg-white p-5 text-sm text-slate-500 aiq-panel">
                Your teacher has not assigned you to a subject yet.
            </p>
        <?php endif; ?>
        </div>
            <button type="submit" class="mt-4 rounded-xl bg-slate-950 px-4 py-2.5 text-xs font-bold text-white">Save selected offerings</button>
    </form> -->

    <!-- <p class="mt-1 text-sm text-slate-500">
        Select only the EDP offerings you are taking in this section. Checked offerings are already selected.
    </p> -->
</section>
    
    <section>

        <div>
            <p class="text-[10px] font-extrabold uppercase
                      tracking-[0.2em] text-indigo-600">
                Assessments
            </p>

            <h3 class="mt-2 text-xl font-extrabold text-slate-950">
                Published Examinations
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Examinations currently available for this class.
            </p>
        </div>


        <div class="mt-6 grid gap-4">

            <?php $__empty_1 = true; $__currentLoopData = $class->exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <div
                class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-4 aiq-panel aiq-panel-interactive
                           sm:flex-row sm:items-center
                           sm:justify-between">

                <div>

                    <div class="flex flex-wrap items-center gap-3">

                        <h4 class="text-sm font-bold text-slate-900">
                            <?php echo e($exam->title); ?>

                        </h4>

                        <?php if($exam->opens_at && now()->lt($exam->opens_at)): ?>
                            <span
                                class="rounded-full bg-amber-50
                                           px-2 py-1
                                           text-[9px] font-extrabold
                                           uppercase tracking-wider
                                           text-amber-700 aiq-badge">
                                Upcoming
                            </span>
                        <?php else: ?>
                            <span
                                class="rounded-full bg-emerald-50
                                           px-2 py-1
                                           text-[9px] font-extrabold
                                           uppercase tracking-wider
                                           text-emerald-600 aiq-badge">
                                Open
                            </span>
                        <?php endif; ?>

                    </div>

                    <p class="mt-2 text-xs text-slate-400">
                        Exam Code:
                        <span class="font-mono font-bold text-slate-600">
                            <?php echo e($exam->exam_code); ?>

                        </span>
                    </p>

                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-[11px] font-medium text-slate-500">
                        <?php if($exam->opens_at): ?>
                            <span>Opens: <?php echo e($exam->opens_at->format('M j, Y · g:i A')); ?></span>
                        <?php else: ?>
                            <span>Opens: Immediately</span>
                        <?php endif; ?>

                        <?php if($exam->closes_at): ?>
                            <span>Deadline: <?php echo e($exam->closes_at->format('M j, Y · g:i A')); ?></span>
                        <?php else: ?>
                            <span>No deadline</span>
                        <?php endif; ?>
                    </div>
                </div>


                <form
                    method="POST"
                    action="<?php echo e(route('student.exam.start')); ?>">
                    <?php echo csrf_field(); ?>

                    <input
                        type="hidden"
                        name="exam_code"
                        value="<?php echo e($exam->exam_code); ?>">

                    <button
                        type="submit"
                        class="rounded-xl bg-slate-950
                                   px-4 py-2.5
                                   text-xs font-bold text-white
                                   transition-all
                                   hover:bg-indigo-600
                                   active:scale-95 aiq-button aiq-button-primary">
                        Open Exam →
                    </button>
                </form>

            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <div class="py-14 text-center aiq-panel">

                <p class="text-sm font-bold text-slate-700">
                    No published examinations
                </p>

                <p class="mt-2 text-sm text-slate-400">
                    Your teacher has not published an examination
                    for this class yet.
                </p>

            </div>

            <?php endif; ?>

        </div>

    </section>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/student/classes/show.blade.php ENDPATH**/ ?>