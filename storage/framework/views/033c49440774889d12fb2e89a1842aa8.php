<?php $__env->startSection('title', 'Exam Management | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Examination Management'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statuses = ['draft', 'published', 'closed'];
    $fieldClass = 'w-full rounded-xl border-slate-300 aiq-field';
    $offeringsById = $offerings->keyBy('id');
?>

<div
    class="space-y-6 aiq-exam-management"
    x-data="{ createOpen: false, editExam: null }"
    @keydown.escape.window="createOpen = false; editExam = null"
>
    <div class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Examination Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Monitor all examination records and publication statuses.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <!-- <button
                type="button"
                @click="createOpen = true"
                class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white aiq-button aiq-button-primary"
            >
                + Add Examination
            </button> -->
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="rounded-xl bg-green-50 p-4 text-sm text-green-700 aiq-alert aiq-alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div role="alert" class="rounded-xl bg-red-50 p-4 text-sm text-red-700 aiq-alert aiq-alert-error">
            <ul class="list-disc pl-5">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white aiq-panel">
        <table class="min-w-full text-left text-sm" data-export-pdf-url="<?php echo e(route('admin.exams.export', request()->query())); ?>">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">Examination</th>
                    <th class="px-5 py-4">Teacher</th>
                    <th class="px-5 py-4">Class / Offering</th>
                    <th class="px-5 py-4">Questions</th>
                    <th class="px-5 py-4">Attempts</th>
                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $exams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $offering = $offeringsById->get($exam->class_subject_id);
                        $sectionName = $exam->class?->name ?? 'Unassigned';
                        $subjectName = $exam->subject?->name ?? 'Unknown subject';

                        if ($offering) {
                            $offeringLabel = "EDP {$offering->edp_code} — {$sectionName} — {$subjectName}";
                        } elseif ($exam->class_subject_id !== null) {
                            $offeringLabel = "Offering #{$exam->class_subject_id} — {$sectionName} — {$subjectName}";
                        } else {
                            $offeringLabel = "No offering recorded — {$sectionName} — {$subjectName}";
                        }

                        $editData = [
                            'update_url' => route('admin.exams.update', $exam),
                            'class_subject_id' => $exam->class_subject_id === null
                                ? ''
                                : (string) $exam->class_subject_id,
                            'offering_label' => $offeringLabel,
                            'has_attempts' => $exam->attempts_count > 0,
                            'title' => $exam->title,
                            'total_items' => $exam->total_items,
                            'duration' => $exam->duration,
                            'passing_score' => $exam->passing_score,
                            'status' => $exam->status,
                        ];
                    ?>

                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900"><?php echo e($exam->title); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($exam->exam_code); ?></p>
                        </td>
                        <td class="px-5 py-4">
                            <?php echo e($exam->teacher?->fname); ?> <?php echo e($exam->teacher?->lname); ?>

                        </td>
                        <td class="px-5 py-4">
                            <p><?php echo e($sectionName); ?></p>
                            <p class="text-xs text-slate-500">
                                <?php echo e($subjectName); ?>

                                <?php if($offering): ?>
                                    · EDP <?php echo e($offering->edp_code); ?>

                                <?php endif; ?>
                            </p>
                        </td>
                        <td class="px-5 py-4"><?php echo e($exam->questions_count); ?></td>
                        <td class="px-5 py-4"><?php echo e($exam->attempts_count); ?></td>
                        <td class="px-5 py-4">
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold capitalize text-indigo-700 aiq-badge">
                                <?php echo e($exam->status); ?>

                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex flex-wrap justify-end gap-2">
                                <a
                                    href="<?php echo e(route('admin.exams.show', $exam)); ?>"
                                    class="font-semibold text-indigo-600 hover:underline aiq-button aiq-button-secondary"
                                >
                                    View
                                </a>

                                <button
                                    type="button"
                                    @click="editExam = <?php echo e(Illuminate\Support\Js::from($editData)); ?>"
                                    class="font-semibold text-slate-700 hover:underline aiq-button aiq-button-secondary"
                                >
                                    Edit
                                </button>

                                <form
                                    method="POST"
                                    action="<?php echo e(route('admin.exams.destroy', $exam)); ?>"
                                    onsubmit="return confirm('Delete this examination?')"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="font-semibold text-red-600 hover:underline aiq-button aiq-button-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                            No examinations found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($exams->links()); ?>


    <?php $__currentLoopData = ['create', 'edit']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isEdit = $mode === 'edit';
            $heading = $isEdit ? 'Edit Examination' : 'Create Examination';
            $openExpression = $isEdit ? 'editExam !== null' : 'createOpen';
            $closeExpression = $isEdit ? 'editExam = null' : 'createOpen = false';
        ?>

        <template x-if="<?php echo e($openExpression); ?>">
            <div
                role="dialog"
                aria-modal="true"
                aria-labelledby="<?php echo e($mode); ?>-exam-heading"
                class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-950/50 p-4"
            >
                <div class="my-auto max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white p-6 shadow-xl aiq-panel">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 id="<?php echo e($mode); ?>-exam-heading" class="text-lg font-bold">
                            <?php echo e($heading); ?>

                        </h2>

                        <button
                            type="button"
                            aria-label="Close dialog"
                            @click="<?php echo e($closeExpression); ?>"
                            class="aiq-button aiq-button-secondary"
                        >
                            ✕
                        </button>
                    </div>

                    <form
                        method="POST"
                        <?php if($isEdit): ?>
                            :action="editExam.update_url"
                        <?php else: ?>
                            action="<?php echo e(route('admin.exams.store')); ?>"
                        <?php endif; ?>
                        class="grid gap-4 sm:grid-cols-2"
                    >
                        <?php echo csrf_field(); ?>
                        <?php if($isEdit): ?>
                            <?php echo method_field('PATCH'); ?>
                        <?php endif; ?>

                        <label class="block sm:col-span-2">
                            <span class="mb-1 block text-sm font-medium">Exam title</span>
                            <input
                                type="text"
                                name="title"
                                maxlength="255"
                                required
                                <?php if($isEdit): ?> x-model="editExam.title" <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                        </label>

                        <div class="sm:col-span-2">
                            <label
                                for="<?php echo e($mode); ?>-offering"
                                class="mb-1 block text-sm font-medium"
                            >
                                Subject offering
                            </label>

                            <?php if($isEdit): ?>
                                <template x-if="editExam.has_attempts">
                                    <div>
                                        <input
                                            id="edit-locked-offering"
                                            type="text"
                                            aria-label="Recorded subject offering"
                                            :value="editExam.offering_label"
                                            readonly
                                            class="<?php echo e($fieldClass); ?>"
                                        >
                                        <input
                                            type="hidden"
                                            name="class_subject_id"
                                            :value="editExam.class_subject_id"
                                        >
                                        <p class="mt-1 text-xs text-slate-500">
                                            This offering is locked because the exam has student attempts.
                                        </p>
                                    </div>
                                </template>
                            <?php endif; ?>

                            <select
                                id="<?php echo e($mode); ?>-offering"
                                name="class_subject_id"
                                required
                                <?php if($isEdit): ?>
                                    x-model="editExam.class_subject_id"
                                    x-show="!editExam.has_attempts"
                                    :disabled="editExam.has_attempts"
                                <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                                <option value="">Select a subject offering</option>
                                <?php $__currentLoopData = $offerings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($choice->id); ?>">
                                        EDP <?php echo e($choice->edp_code); ?> —
                                        <?php echo e($choice->schoolClass?->name); ?> —
                                        <?php echo e($choice->subject?->name); ?> —
                                        <?php echo e($choice->teacher?->fname); ?> <?php echo e($choice->teacher?->lname); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>

                            <?php if($offerings->isEmpty()): ?>
                                <p class="mt-1 text-sm text-slate-500">
                                    No subject offerings with an assigned teacher are available.
                                </p>
                            <?php endif; ?>
                        </div>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Total items</span>
                            <input
                                type="number"
                                name="total_items"
                                min="1"
                                required
                                <?php if($isEdit): ?> x-model="editExam.total_items" <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Duration (minutes)</span>
                            <input
                                type="number"
                                name="duration"
                                min="1"
                                required
                                <?php if($isEdit): ?>
                                    x-model="editExam.duration"
                                <?php else: ?>
                                    value="60"
                                <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Passing score (%)</span>
                            <input
                                type="number"
                                name="passing_score"
                                min="0"
                                max="100"
                                required
                                <?php if($isEdit): ?>
                                    x-model="editExam.passing_score"
                                <?php else: ?>
                                    value="75"
                                <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1 block text-sm font-medium">Status</span>
                            <select
                                name="status"
                                required
                                <?php if($isEdit): ?> x-model="editExam.status" <?php endif; ?>
                                class="<?php echo e($fieldClass); ?>"
                            >
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status); ?>"><?php echo e(ucfirst($status)); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </label>

                        <button
                            type="submit"
                            class="sm:col-span-2 w-full rounded-xl bg-indigo-600 py-3 font-semibold text-white aiq-button aiq-button-primary"
                        >
                            <?php echo e($isEdit ? 'Save Changes' : 'Create Examination'); ?>

                        </button>
                    </form>
                </div>
            </div>
        </template>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/exams/index.blade.php ENDPATH**/ ?>