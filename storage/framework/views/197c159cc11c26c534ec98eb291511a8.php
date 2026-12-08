<?php $__env->startSection('title', 'My Profile'); ?>
<?php $__env->startSection('eyebrow', 'Account Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl space-y-6 aiq-profile-settings">

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white aiq-panel aiq-panel-interactive">
        <div class="grid gap-6 bg-gradient-to-r from-indigo-50 via-white to-violet-50 p-6 sm:p-8 lg:grid-cols-[1fr_auto] lg:items-center">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-black text-white shadow-lg shadow-indigo-200">
                    <?php echo e(strtoupper(substr($user->fname ?: 'U', 0, 1).substr($user->lname ?: '', 0, 1))); ?>

                </div>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-indigo-600"><?php echo e(ucfirst($user->role)); ?> account</p>
                    <h1 class="mt-1 text-2xl font-black text-slate-950"><?php echo e(trim($user->fname.' '.$user->lname) ?: 'User Profile'); ?></h1>
                    <p class="mt-1 text-sm text-slate-500"><?php echo e($user->email); ?></p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <?php $__currentLoopData = $profileStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="min-w-24 rounded-xl border border-slate-200 bg-white px-4 py-3 text-center shadow-sm">
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-slate-400"><?php echo e($label); ?></p>
                        <p class="mt-1 text-lg font-black text-slate-950"><?php echo e($value); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">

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

            <?php if($user->role !== 'admin'): ?>
            <div class="grid gap-5 sm:grid-cols-2" x-data="{ departmentCode: <?php echo e(Illuminate\Support\Js::from($department?->code ?? '')); ?> }">
                <div>
                    <label for="department_id" class="mb-1 block text-sm font-semibold text-slate-700">Department</label>
                    <select id="department_id" name="department_id" required
                        @change="departmentCode = $event.target.selectedOptions[0].dataset.code"
                        class="w-full rounded-xl border-slate-300 aiq-field">
                        <option value="">Select department</option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departmentOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($departmentOption->id); ?>" data-code="<?php echo e($departmentOption->code); ?>"
                                <?php if((string) old('department_id', $user->department_id) === (string) $departmentOption->id): echo 'selected'; endif; ?>>
                                <?php echo e($departmentOption->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <?php if($user->role === 'student'): ?>
                <div>
                    <label for="year_level" class="mb-1 block text-sm font-semibold text-slate-700">Year level</label>
                    <select id="year_level" name="year_level" required class="w-full rounded-xl border-slate-300 aiq-field">
                        <option value="">Select year level</option>
                        <?php $__currentLoopData = ['Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6','Grade 7','Grade 8','Grade 9','Grade 10']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($level); ?>" x-show="departmentCode === 'BED'" <?php if(old('year_level', $user->year_level) === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = ['Grade 11','Grade 12']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($level); ?>" x-show="departmentCode === 'SHS'" <?php if(old('year_level', $user->year_level) === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = ['1st Year','2nd Year','3rd Year','4th Year']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($level); ?>" x-show="departmentCode !== '' && departmentCode !== 'BED' && departmentCode !== 'SHS'" <?php if(old('year_level', $user->year_level) === $level): echo 'selected'; endif; ?>><?php echo e($level); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['year_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 aiq-button aiq-button-primary">
                Save profile
            </button>
        </form>
    </section>

    <aside class="space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
            <h2 class="text-sm font-black text-slate-950">Account Details</h2>

            <?php
                $profileAccountId = $user->role === 'teacher'
                    ? $user->teacher_id
                    : ($user->role === 'student' ? $user->student_id : null);
            ?>

            <dl class="mt-4 space-y-4 text-sm">
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Account ID</dt>
                    <dd class="mt-1 font-mono font-bold text-slate-900"><?php echo e($profileAccountId ?? 'System account'); ?></dd>
                </div>
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Department</dt>
                    <dd class="mt-1 font-semibold text-slate-900"><?php echo e($department?->name ?? 'Unassigned'); ?></dd>
                </div>
                <?php if($user->role === 'student'): ?>
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Year Level</dt>
                    <dd class="mt-1 font-semibold text-slate-900"><?php echo e($user->year_level ?: 'Not set'); ?></dd>
                </div>
                <?php endif; ?>
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Email Verification</dt>
                    <dd class="mt-2">
                        <?php if($user->email_verified_at): ?>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Verified</span>
                            <?php if(session('status') === 'email-verified-successfully'): ?>
                                <p class="mt-2 text-xs font-semibold text-emerald-700" role="status">✓ Email verified successfully!</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700">Not verified</span>

                            <?php if(session('status') === 'verification-code-sent'): ?>
                                <p class="mt-2 text-xs font-semibold text-emerald-700" role="status">
                                    ✓ Verification code sent to <?php echo e($user->email); ?>. It expires in 15 minutes.
                                </p>
                            <?php endif; ?>

                            <?php if($errors->has('code')): ?>
                                <p class="mt-2 text-xs font-semibold text-rose-600" role="alert">
                                    <?php echo e($errors->first('code')); ?>

                                </p>
                            <?php endif; ?>

                            <form method="POST" action="<?php echo e(route('verification.code.send')); ?>" class="mt-3" x-data="{ sending: false }" @submit="sending = true">
                                <?php echo csrf_field(); ?>
                                <button type="submit" x-bind:disabled="sending"
                                    class="w-full rounded-xl border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-wait disabled:opacity-70">
                                    <span x-show="!sending">Send 6-digit code</span>
                                    <span x-show="sending">Sending code...</span>
                                </button>
                            </form>

                            <form method="POST" action="<?php echo e(route('verification.code.verify')); ?>" class="mt-3 space-y-2" x-data="{ verifying: false }" @submit="verifying = true">
                                <?php echo csrf_field(); ?>
                                <input type="text" name="code" inputmode="numeric" autocomplete="one-time-code"
                                    maxlength="6" pattern="[0-9]{6}" required
                                    placeholder="Enter 6-digit code"
                                    value="<?php echo e(old('code')); ?>"
                                    class="w-full rounded-xl border-slate-300 px-3 py-2.5 text-center font-mono text-sm font-bold tracking-[0.25em] aiq-field">
                                <button type="submit" x-bind:disabled="verifying"
                                    class="w-full rounded-xl bg-indigo-600 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-indigo-700 disabled:cursor-wait disabled:opacity-70">
                                    <span x-show="!verifying">Verify email</span>
                                    <span x-show="verifying">Verifying...</span>
                                </button>
                            </form>
                        <?php endif; ?>
                    </dd>
                </div>
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Member Since</dt>
                    <dd class="mt-1 font-semibold text-slate-900"><?php echo e($user->created_at?->format('M d, Y') ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Last Updated</dt>
                    <dd class="mt-1 font-semibold text-slate-900"><?php echo e($user->updated_at?->format('M d, Y h:i A') ?? '—'); ?></dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
            <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </section>
    </aside>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/profile/edit.blade.php ENDPATH**/ ?>