<?php $__env->startSection('title', 'Subjects'); ?>
<?php $__env->startSection('eyebrow', 'Teacher Workspace'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8 aiq-subject-management">
    <header class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-950">Subjects</h1>
            <p class="mt-1 text-sm text-slate-500">
                Review admin-assigned subjects and manage student enrollment.
            </p>
        </div>
        <span class="w-fit rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700 aiq-badge">
            <?php echo e($offerings->count()); ?> <?php echo e(Illuminate\Support\Str::plural('subject', $offerings->count())); ?>

        </span>
    </header>

    <?php if($errors->any()): ?>
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700 aiq-alert aiq-alert-error" role="alert">
            <p class="font-bold">Please check the form</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    

    <section id="my-subjects" class="space-y-4">
        <div>
            <h2 class="text-lg font-bold text-slate-950">My Subjects</h2>
            <p class="mt-1 text-sm text-slate-500">Review offerings and update student enrollment.</p>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $offerings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offering): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm aiq-panel aiq-panel-interactive">
                <form data-student-filter data-class-id="<?php echo e($offering->class_id); ?>" method="POST" action="<?php echo e(route('teacher.subjects.students.sync', $offering)); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="grid gap-4 border-b border-slate-100 bg-slate-50 p-5 sm:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Subject</p>
                            <p class="mt-1 font-bold text-slate-900"><?php echo e($offering->subject->name); ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">EDP code</p>
                            <p class="mt-1 font-mono font-semibold text-slate-800"><?php echo e($offering->edp_code); ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Assigned class</p>
                            <p class="mt-1 font-semibold text-slate-800"><?php echo e($offering->schoolClass?->name ?? 'Class unavailable'); ?></p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Schedule</p>
                            <p class="mt-1 font-semibold text-slate-800"><?php echo e($offering->schedule); ?></p>
                        </div>
                    </div>

                    <div class="p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-sm font-bold text-slate-800">Enrolled students</h3>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600 aiq-badge">
                            <?php echo e($offering->students_count); ?> enrolled
                        </span>
                    </div>

                    <div class="mt-3 grid max-h-72 gap-2 overflow-y-auto sm:grid-cols-2 lg:grid-cols-3">
                        <?php $__empty_2 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                            <?php
                                $studentClassIds = $classes
                                    ->filter(fn ($class) => $class->students->contains('id', $student->id))
                                    ->pluck('id')
                                    ->implode(',');
                            ?>
                            <label data-student-option data-class-ids="<?php echo e($studentClassIds); ?>" style="display: none;" class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-3 py-3 transition hover:border-indigo-200 hover:bg-indigo-50/40 aiq-panel-interactive">
                                <input
                                    type="checkbox"
                                    name="student_ids[]"
                                    value="<?php echo e($student->id); ?>"
                                    <?php if($offering->students->contains('id', $student->id)): echo 'checked'; endif; ?>
                                    class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 aiq-check">
                                <span class="min-w-0 text-sm">
                                    <span class="block truncate font-semibold text-slate-800"><?php echo e($student->fname); ?> <?php echo e($student->lname); ?></span>
                                    <span class="block truncate text-xs text-slate-400"><?php echo e($student->email); ?></span>
                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                            <p class="text-sm text-slate-500">There are no student accounts yet.</p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">Unchecked students will be removed from this subject.</p>
                        <button type="submit" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50 active:scale-[0.98] aiq-button aiq-button-success">
                            Save changes
                        </button>
                    </div>
                    </div>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center aiq-panel">
                <p class="font-bold text-slate-800">No subjects assigned yet</p>
                <p class="mt-1 text-sm text-slate-500">An administrator must assign a subject offering to you.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        function filterStudents(form) {
            const classId = form.dataset.classId;
            const options = [...form.querySelectorAll('[data-student-option]')];
            let visibleCount = 0;

            options.forEach((option) => {
                const checkbox = option.querySelector('input[type="checkbox"]');
                const classIds = (option.dataset.classIds || '').split(',');
                const isEligible = classId !== '' && classIds.includes(classId);

                option.style.display = isEligible ? '' : 'none';
                checkbox.disabled = !isEligible;

                if (!isEligible) {
                    checkbox.checked = false;
                } else {
                    visibleCount++;
                }
            });

            const count = form.querySelector('.student-count');
            if (count) {
                count.textContent = `${visibleCount} available`;
            }
        }

        document.querySelectorAll('form[data-student-filter]').forEach((form) => {
            filterStudents(form);
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/teacher/subjects/index.blade.php ENDPATH**/ ?>