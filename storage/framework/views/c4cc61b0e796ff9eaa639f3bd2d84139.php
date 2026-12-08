

<?php $__env->startSection('title', $department->name . ' | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Department Teachers'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl space-y-5">

    <a href="<?php echo e(route('admin.department-directory.index')); ?>"
       class="inline-block text-sm font-semibold text-indigo-700 underline">
        &larr; All departments
    </a>

    <header class="aiq-panel rounded-2xl p-5 sm:p-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            <?php echo e($department->code); ?>

            &middot;
            <?php echo e($department->is_active ? 'Active' : 'Inactive'); ?>

        </p>

        <h1 class="mt-1 text-2xl font-bold text-slate-900">
            <?php echo e($department->name); ?>

        </h1>
    </header>

    <?php if(session('success')): ?>
        <p role="status"
           class="aiq-alert aiq-alert-success rounded-xl bg-emerald-50
                  px-4 py-3 text-sm text-emerald-800">
            <?php echo e(session('success')); ?>

        </p>
    <?php endif; ?>

    <?php if($department->is_active && $availableTeachers->isNotEmpty()): ?>
        <form method="POST"
              action="<?php echo e(route('admin.department-directory.teachers.assign', $department->id)); ?>"
              class="aiq-panel rounded-2xl p-5 sm:p-6">

            <?php echo csrf_field(); ?>

            <label for="teacher_user_id"
                   class="block text-sm font-semibold text-slate-800">
                Assign a teacher
            </label>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <select id="teacher_user_id"
                        name="teacher_user_id"
                        required
                        <?php $__errorArgs = ['teacher_user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        class="aiq-field min-w-0 flex-1 rounded-xl
                               border-slate-300 bg-white">

                    <option value="">Select a teacher</option>

                    <?php $__currentLoopData = $availableTeachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>"
                                <?php if((string) old('teacher_user_id') === (string) $teacher->id): echo 'selected'; endif; ?>>
                            <?php echo e(trim($teacher->fname . ' ' . $teacher->lname) ?: $teacher->email); ?>

                            — <?php echo e($teacher->school_id ?: $teacher->email); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <button type="submit"
                        class="aiq-button aiq-button-primary rounded-xl
                               bg-indigo-600 px-4 py-2 text-sm
                               font-semibold text-white">
                    Assign teacher
                </button>
            </div>
        </form>
    <?php elseif(! $department->is_active): ?>
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            This department is inactive. Reactivate it to assign more teachers.
        </p>
    <?php else: ?>
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            No additional teacher accounts are available to assign.
        </p>
    <?php endif; ?>

    <?php $__errorArgs = ['teacher_user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p role="alert" class="text-sm font-semibold text-rose-700">
            <?php echo e($message); ?>

        </p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <section class="aiq-panel overflow-hidden rounded-2xl bg-white">
        <h2 class="px-5 py-4 text-lg font-bold text-slate-900">
            Teacher roster (<?php echo e($assignedTeachers->count()); ?>)
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-5 py-3">Teacher</th>
                        <th scope="col" class="px-5 py-3">School ID</th>
                        <th scope="col" class="px-5 py-3">Email</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $assignedTeachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-900">
                                <?php echo e(trim($teacher->fname . ' ' . $teacher->lname) ?: $teacher->email); ?>

                            </td>
                            <td class="px-5 py-3 text-slate-700">
                                <?php echo e($teacher->school_id ?: 'Unassigned'); ?>

                            </td>
                            <td class="px-5 py-3 text-slate-700">
                                <?php echo e($teacher->email); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="3" class="px-5 py-6 text-slate-600">
                                No teachers have been assigned to this department.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/departments/teachers.blade.php ENDPATH**/ ?>