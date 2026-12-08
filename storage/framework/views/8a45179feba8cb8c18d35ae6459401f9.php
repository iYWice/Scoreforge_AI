<?php
    $selectedOffering = old(
        'class_subject_id',
        $exam->class_subject_id ?? request()->query('offering')
    );
?>

<div class="space-y-2">
    <label for="exam_offering" class="block text-sm font-bold text-slate-700">
        Assigned subject offering
    </label>

    <select
        id="exam_offering"
        name="class_subject_id"
        required
        class="w-full rounded-xl border-slate-300"
    >
        <option value="">Select a class, subject, and EDP code</option>

        <?php $__currentLoopData = $offerings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offering): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option
                value="<?php echo e($offering->id); ?>"
                <?php if((string) $selectedOffering === (string) $offering->id): echo 'selected'; endif; ?>
            >
                <?php echo e($offering->schoolClass?->name); ?> —
                <?php echo e($offering->subject?->name); ?> —
                EDP <?php echo e($offering->edp_code); ?>

                <?php if($offering->academic_term): ?>
                    (<?php echo e($offering->academic_term); ?>)
                <?php endif; ?>
            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <?php if($offerings->isEmpty()): ?>
        <p class="text-sm text-slate-600">
            You have no assigned subject offerings yet.
        </p>
    <?php endif; ?>

    <?php $__errorArgs = ['class_subject_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p class="text-sm text-red-600"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/teacher/exams/_offering-field.blade.php ENDPATH**/ ?>