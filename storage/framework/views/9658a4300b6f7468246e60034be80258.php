

<?php $__env->startSection('title', 'Departments | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Departments'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl space-y-6">

    <header class="aiq-panel overflow-hidden rounded-2xl border border-indigo-100 bg-gradient-to-br from-white via-indigo-50/60 to-violet-100/70 p-6 sm:p-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-indigo-600">Organization</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-950">Department directory</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">Manage department details, teacher assignments, and sections from one place.</p>
            </div>
            <div class="flex gap-3">
                <div class="rounded-xl border border-white/80 bg-white/80 px-4 py-3 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Departments</p>
                    <p class="mt-1 text-xl font-black text-slate-900"><?php echo e($departments->count()); ?></p>
                </div>
                <div class="rounded-xl border border-white/80 bg-white/80 px-4 py-3 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Active</p>
                    <p class="mt-1 text-xl font-black text-emerald-700"><?php echo e($departments->where('is_active', 1)->count()); ?></p>
                </div>
            </div>
        </div>
    </header>

    <?php if(session('success')): ?>
        <p role="status"
           class="aiq-alert aiq-alert-success rounded-xl bg-emerald-50
                  px-4 py-3 text-sm font-medium text-emerald-800">
            <?php echo e(session('success')); ?>

        </p>
    <?php endif; ?>

    <section aria-label="Department directory">
        <ul class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $editingThisRow = $errors->any()
                        && (string) old('editing_department_id') === (string) $department->id;

                    $selectedStatus = $editingThisRow
                        ? (string) old('is_active', $department->is_active)
                        : (string) $department->is_active;
                ?>

                <li class="aiq-panel flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="inline-flex rounded-lg bg-indigo-50 px-2.5 py-1 font-mono text-[11px] font-extrabold tracking-wider text-indigo-700">
                                <?php echo e($department->code); ?>

                            </span>
                            <h2 class="mt-3 text-lg font-bold leading-snug text-slate-900">
                                <?php echo e($department->name); ?>

                            </h2>
                        </div>

                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-700' => $department->is_active,
                            'bg-slate-100 text-slate-600' => !$department->is_active,
                        ]); ?>">
                            <?php echo e($department->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2">
                        <a href="<?php echo e(route('admin.department-directory.teachers', $department->id)); ?>"
                           class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-center text-xs font-bold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                            View teachers
                        </a>
                        <a href="<?php echo e(route('admin.department-directory.sections', $department->id)); ?>"
                           class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-center text-xs font-bold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                            View sections
                        </a>
                    </div>

                    <div class="mt-2 grid grid-cols-3 gap-2">
                        <a href="<?php echo e(route('admin.department-directory.export', [$department->id, 'format' => 'csv'])); ?>"
                           class="rounded-xl border border-slate-200 px-3 py-2.5 text-center text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                            Download CSV
                        </a>
                        <a href="<?php echo e(route('admin.department-directory.export', [$department->id, 'format' => 'pdf'])); ?>"
                           target="_blank"
                           class="rounded-xl border border-slate-200 px-3 py-2.5 text-center text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                            Download PDF
                        </a>
                        <button type="button"
                            data-plain
                                data-department-excel-url="<?php echo e(route('admin.department-directory.export', [$department->id, 'format' => 'xlsx'])); ?>"
                                class="rounded-xl border border-slate-200 px-3 py-2.5 text-center text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                            Download Excel
                        </button>
                    </div>

                    <details class="mt-5 border-t border-slate-100 pt-4" <?php if($editingThisRow): ?> open <?php endif; ?>>
                        <summary class="w-fit cursor-pointer list-none rounded-lg px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-50">
                            <span class="inline-flex items-center gap-2">
                                Edit department
                                <span aria-hidden="true">⌄</span>
                            </span>
                        </summary>

                        <form method="POST"
                              action="<?php echo e(route('admin.department-directory.update', $department->id)); ?>"
                              class="mt-4 grid gap-4 rounded-xl border border-slate-200
                                     bg-slate-50 p-4 sm:grid-cols-2">

                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>

                            <input type="hidden"
                                   name="editing_department_id"
                                   value="<?php echo e($department->id); ?>">

                            <?php if($editingThisRow): ?>
                                <ul role="alert"
                                    class="list-inside list-disc text-sm text-rose-700 sm:col-span-2">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php endif; ?>

                            <label class="block text-sm font-semibold text-slate-700">
                                Department code

                                <input type="text"
                                       name="code"
                                       required
                                       maxlength="32"
                                       value="<?php echo e($editingThisRow ? old('code') : $department->code); ?>"
                                       class="aiq-field mt-1 block w-full rounded-xl
                                              border-slate-300 bg-white">
                            </label>

                            <label class="block text-sm font-semibold text-slate-700">
                                Department name

                                <input type="text"
                                       name="name"
                                       required
                                       maxlength="255"
                                       value="<?php echo e($editingThisRow ? old('name') : $department->name); ?>"
                                       class="aiq-field mt-1 block w-full rounded-xl
                                              border-slate-300 bg-white">
                            </label>

                            <label class="block text-sm font-semibold text-slate-700">
                                Status

                                <select name="is_active"
                                        class="aiq-field mt-1 block w-full rounded-xl
                                               border-slate-300 bg-white">
                                    <option value="1" <?php if($selectedStatus === '1'): echo 'selected'; endif; ?>>
                                        Active
                                    </option>
                                    <option value="0" <?php if($selectedStatus === '0'): echo 'selected'; endif; ?>>
                                        Inactive
                                    </option>
                                </select>
                            </label>

                            <div class="flex items-end">
                                <button type="submit"
                                        class="aiq-button aiq-button-primary rounded-xl
                                               bg-indigo-600 px-4 py-2 text-sm
                                               font-semibold text-white">
                                    Save changes
                                </button>
                            </div>
                        </form>
                    </details>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center text-sm text-slate-600">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-xl font-bold text-indigo-600">D</span>
                    <p class="mt-4 font-semibold text-slate-800">
                    No departments have been added yet.
                    </p>
                </li>
            <?php endif; ?>
        </ul>
    </section>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/departments/directory.blade.php ENDPATH**/ ?>