<?php $__env->startSection('title', 'Class Management | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Class Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 aiq-class-management" x-data="{ createOpen: false, editClass: null }">

    <div class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Class Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage classes, teachers, subjects, and enrollment.
            </p>
        </div>
        <button type="button" @click="createOpen = true"
            class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">
            + Add Class
        </button>
    </div>

    <?php if(session('success')): ?>
        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700 aiq-alert aiq-alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700 aiq-alert aiq-alert-error">
            <ul class="list-disc pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="GET" action="<?php echo e(route('admin.classes.index')); ?>"
        class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 aiq-panel sm:grid-cols-2 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
        <label class="block text-xs font-semibold text-slate-600">
            From
            <input type="datetime-local" name="date_from" value="<?php echo e(request('date_from')); ?>"
                class="mt-1 w-full rounded-xl border-slate-300 text-sm aiq-field">
        </label>
        <label class="block text-xs font-semibold text-slate-600">
            Until
            <input type="datetime-local" name="date_to" value="<?php echo e(request('date_to')); ?>"
                class="mt-1 w-full rounded-xl border-slate-300 text-sm aiq-field">
        </label>
        <div class="flex gap-2">
            <button class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-medium text-white aiq-button aiq-button-secondary">Apply</button>
            <?php if(request()->filled('date_from') || request()->filled('date_to')): ?>
                <a href="<?php echo e(route('admin.classes.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 aiq-button aiq-button-secondary">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white aiq-panel">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">Class</th>
                    <th class="px-5 py-4">Code</th>
                    <th class="px-5 py-4">Subject</th>
                    <th class="px-5 py-4">Teacher</th>
                    <th class="px-5 py-4">Students</th>
                    <th class="px-5 py-4">Exams</th>
                    <th class="px-5 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-5 py-4 font-semibold text-slate-900">
                        <?php echo e($class->name); ?>

                    </td>
                    <td class="px-5 py-4">
                        <code><?php echo e($class->class_code); ?></code>
                    </td>
                    <td class="px-5 py-4">
                        <?php echo e(collect([$class->subject?->name])->merge($class->classSubjects->pluck('subject.name'))->filter()->unique()->implode(', ') ?: 'Unassigned'); ?>

                    </td>
                    <td class="px-5 py-4">
                        <?php echo e($class->teacher?->fname); ?>

                        <?php echo e($class->teacher?->lname); ?>

                    </td>
                    <td class="px-5 py-4"><?php echo e($class->students_count); ?></td>
                    <td class="px-5 py-4"><?php echo e($class->exams_count); ?></td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex flex-wrap justify-end gap-2">
                            <a href="<?php echo e(route('admin.classes.show', $class)); ?>"
                                class="font-semibold text-indigo-600 hover:underline aiq-button aiq-button-secondary">View</a>
                            <button type="button"
                                @click="editClass = <?php echo e(Illuminate\Support\Js::from([
                                    'id' => $class->id,
                                    'name' => $class->name,
                                    'subject_id' => $class->subject_id,
                                    'created_by' => $class->created_by,
                                ])); ?>"
                                class="font-semibold text-slate-700 hover:underline aiq-button aiq-button-secondary">Edit / Assign Teacher</button>
                            <form method="POST" action="<?php echo e(route('admin.classes.destroy', $class)); ?>" onsubmit="return confirm('Delete this class?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="font-semibold text-red-600 hover:underline aiq-button aiq-button-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-slate-500 aiq-panel">
                        No classes found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($classes->links()); ?>


    <div x-show="createOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl aiq-panel">
            <div class="mb-5 flex items-center justify-between"><h2 class="text-lg font-bold">Create Class</h2><button type="button" @click="createOpen = false" class="aiq-button aiq-button-secondary" style="width:40px;min-width:40px;height:40px;min-height:40px;padding:0">✕</button></div>
            <form method="POST" action="<?php echo e(route('admin.classes.store')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <input name="name" required maxlength="255" placeholder="Class name" class="w-full rounded-xl border-slate-300 aiq-field">
                <select name="subject_id" class="w-full rounded-xl border-slate-300 aiq-field">
                    <option value="">No subject</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($subject->id); ?>"><?php echo e($subject->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <select name="created_by" required class="w-full rounded-xl border-slate-300 aiq-field">
                    <option value="">Select teacher</option>
                    <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($teacher->id); ?>"><?php echo e($teacher->fname); ?> <?php echo e($teacher->lname); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary">Create Class</button>
            </form>
        </div>
    </div>

    <div x-show="editClass" x-cloak class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4">
        <div class="my-auto w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl aiq-panel">
            <div class="mb-5 flex items-center justify-between"><h2 class="text-lg font-bold">Edit Class</h2><button type="button" @click="editClass = null" class="aiq-button aiq-button-secondary" style="width:40px;min-width:40px;height:40px;min-height:40px;padding:0">✕</button></div>
            <template x-if="editClass">
                <form method="POST" :action="'<?php echo e(url('/admin/classes')); ?>/' + editClass.id" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <input name="name" x-model="editClass.name" required maxlength="255" class="w-full rounded-xl border-slate-300 aiq-field">
                    <select name="subject_id" x-model="editClass.subject_id" class="w-full rounded-xl border-slate-300 aiq-field">
                        <option value="">No subject</option>
                        <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($subject->id); ?>"><?php echo e($subject->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <select name="created_by" x-model="editClass.created_by" required class="w-full rounded-xl border-slate-300 aiq-field">
                        <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($teacher->id); ?>"><?php echo e($teacher->fname); ?> <?php echo e($teacher->lname); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button class="w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary">Save Changes</button>
                </form>
            </template>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/classes/index.blade.php ENDPATH**/ ?>