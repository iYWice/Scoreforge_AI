<?php $__env->startSection('title', 'Class Management | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Class Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 aiq-class-management" x-data="{ createOpen: false, editClass: null, teacherSearch: '', subjectSearch: '', editTeacherSearch: '', editSubjectSearch: '' }">

    <div class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Class Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Manage classes, teachers, subjects, and enrollment.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('admin.classes.export', ['format' => 'csv'])); ?>"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                Export CSV
            </a>
            <a href="<?php echo e(route('admin.classes.export', ['format' => 'pdf'])); ?>" target="_blank"
                class="rounded-xl border border-slate-300 bg-slate-950 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-indigo-700">
                Export PDF
            </a>
            <button type="button" @click="createOpen = true"
                class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">
                + Add Class
            </button>
        </div>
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


    <div x-show="createOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4 backdrop-blur-sm">
        <div class="my-auto w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl aiq-panel">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-5">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-indigo-600">New section</span>
                    <h2 class="mt-1 text-xl font-black text-slate-950">Create Class</h2>
                    <p class="mt-1 text-sm text-slate-500">Set up a class and assign its primary teacher.</p>
                </div>
                <button type="button" @click="createOpen = false" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-slate-300 hover:text-slate-950" aria-label="Close">✕</button>
            </div>

            <form method="POST" action="<?php echo e(route('admin.classes.store')); ?>" class="space-y-5 p-6">
                <?php echo csrf_field(); ?>

                <label class="block">
                    <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Class name <span class="text-rose-500">*</span></span>
                    <input name="name" required maxlength="255" placeholder="e.g. BSIT 2A"
                        class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold text-slate-900 aiq-field">
                    <span class="mt-2 block text-xs text-slate-400">Use a recognizable section or class name.</span>
                </label>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Primary subject</span>
                        <input type="search" x-model="subjectSearch" placeholder="Search subjects..."
                            class="mb-2 w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                        <select name="subject_id" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                            <option value="">No subject selected</option>
                            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($subject->id); ?>"
                                    x-show="<?php echo e(Illuminate\Support\Js::from(strtolower($subject->name))); ?>.includes(subjectSearch.toLowerCase())">
                                    <?php echo e($subject->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="mt-2 block text-xs text-slate-400">Search and choose an optional primary subject.</span>
                    </div>

                    <div>
                        <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Assigned teacher <span class="text-rose-500">*</span></span>
                        <input type="search" x-model="teacherSearch" placeholder="Search teacher name..."
                            class="mb-2 w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                        <select name="created_by" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                            <option value="">Select a teacher</option>
                            <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($teacher->id); ?>"
                                    x-show="<?php echo e(Illuminate\Support\Js::from(strtolower(trim($teacher->fname.' '.$teacher->lname.' '.$teacher->email)))); ?>.includes(teacherSearch.toLowerCase())">
                                    <?php echo e(trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="mt-2 block text-xs text-slate-400">Search and select the required class owner.</span>
                    </div>
                </div>

                <div class="rounded-xl border border-indigo-100 bg-indigo-50/70 px-4 py-3 text-xs leading-5 text-indigo-800">
                    <strong>What happens next?</strong> AI-Q creates a unique class code automatically. You can manage enrollments and additional subjects from the class details page.
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                    <button type="button" @click="createOpen = false" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 aiq-button aiq-button-primary">Create Class</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="editClass" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4 backdrop-blur-sm">
        <div class="my-auto w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl aiq-panel">
            <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-gradient-to-r from-indigo-50 via-white to-violet-50 px-6 py-5">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-indigo-600">Class settings</span>
                    <h2 class="mt-1 text-xl font-black text-slate-950">Edit Class</h2>
                    <p class="mt-1 text-sm text-slate-500">Update the class details, subject, and assigned teacher.</p>
                </div>
                <button type="button" @click="editClass = null" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-slate-300 hover:text-slate-950" aria-label="Close">✕</button>
            </div>

            <template x-if="editClass">
                <form method="POST" :action="'<?php echo e(url('/admin/classes')); ?>/' + editClass.id" class="space-y-5 p-6">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    <label class="block">
                        <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Class name <span class="text-rose-500">*</span></span>
                        <input name="name" x-model="editClass.name" required maxlength="255"
                            class="w-full rounded-xl border-slate-300 px-4 py-3 text-sm font-semibold text-slate-900 aiq-field">
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Primary subject</span>
                            <input type="search" x-model="editSubjectSearch" placeholder="Search subjects..."
                                class="mb-2 w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                            <select name="subject_id" x-model="editClass.subject_id" class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                                <option value="">No subject selected</option>
                                <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($subject->id); ?>"
                                        x-show="<?php echo e(Illuminate\Support\Js::from(strtolower($subject->name))); ?>.includes(editSubjectSearch.toLowerCase())">
                                        <?php echo e($subject->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div>
                            <span class="mb-2 block text-xs font-extrabold uppercase tracking-[0.12em] text-slate-600">Assigned teacher <span class="text-rose-500">*</span></span>
                            <input type="search" x-model="editTeacherSearch" placeholder="Search teacher name..."
                                class="mb-2 w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                            <select name="created_by" x-model="editClass.created_by" required class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-sm aiq-field">
                                <option value="">Select a teacher</option>
                                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($teacher->id); ?>"
                                        x-show="<?php echo e(Illuminate\Support\Js::from(strtolower(trim($teacher->fname.' '.$teacher->lname.' '.$teacher->email)))); ?>.includes(editTeacherSearch.toLowerCase())">
                                        <?php echo e(trim($teacher->fname.' '.$teacher->lname) ?: $teacher->email); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" @click="editClass = null" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">Cancel</button>
                        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 aiq-button aiq-button-primary">Save Changes</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/classes/index.blade.php ENDPATH**/ ?>