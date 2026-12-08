<?php $__env->startSection('title', 'My Profile'); ?>
<?php $__env->startSection('eyebrow', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-3xl space-y-6 aiq-profile-settings">

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 aiq-panel aiq-panel-interactive">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-slate-900">Profile information</h2>
            <p class="mt-1 text-sm text-slate-500">
                Update your name and email address.
            </p>
        </div>

        <?php if(session('status') === 'profile-updated'): ?>
        <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700 aiq-alert aiq-alert-success">
            Profile saved.
        </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="fname" class="mb-1 block text-sm font-semibold text-slate-700">
                        First name
                    </label>
                    <input
                        id="fname"
                        name="fname"
                        type="text"
                        value="<?php echo e(old('fname', $user->fname)); ?>"
                        required
                        maxlength="255"
                        autocomplete="given-name"
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 aiq-field">
                    <?php $__errorArgs = ['fname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label for="lname" class="mb-1 block text-sm font-semibold text-slate-700">
                        Last name
                    </label>
                    <input
                        id="lname"
                        name="lname"
                        type="text"
                        value="<?php echo e(old('lname', $user->lname)); ?>"
                        required
                        maxlength="255"
                        autocomplete="family-name"
                        class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 aiq-field">
                    <?php $__errorArgs = ['lname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">
                    Email address
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?php echo e(old('email', $user->email)); ?>"
                    required
                    maxlength="255"
                    autocomplete="email"
                    class="w-full rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 aiq-field">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div>
                <span class="mb-1 block text-sm font-semibold text-slate-700">Account role</span>
                <p class="mt-1 w-fit text-sm capitalize text-slate-600 aiq-badge"><?php echo e($user->role); ?></p>
                <p class="mt-1 text-xs text-slate-500">Your role can’t be changed from this page.</p>
            </div>

            <?php
                $profileAccountId = $user->role === 'teacher'
                    ? $user->teacher_id
                    : ($user->role === 'student' ? $user->student_id : null);
            ?>
            <?php if($profileAccountId): ?>
            <div class="rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3">
                <span class="block text-[9px] font-extrabold uppercase tracking-[0.16em] text-indigo-500">Generated Account ID</span>
                <p class="mt-1 font-mono text-xl font-black tracking-[0.12em] text-slate-950"><?php echo e($profileAccountId); ?></p>
                <p class="mt-1 text-xs text-slate-500">Use this ID for account identification and school records.</p>
            </div>
            <?php endif; ?>

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 aiq-button aiq-button-primary">
                Save profile
            </button>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 aiq-panel aiq-panel-interactive">
        <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/profile/edit.blade.php ENDPATH**/ ?>