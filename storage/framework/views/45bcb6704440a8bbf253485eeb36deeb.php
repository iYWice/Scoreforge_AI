<?php $__env->startSection('title', 'Activity Logs | AI-Q'); ?>
<?php $__env->startSection('page-title', 'Activity Logs'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 aiq-activity-logs">
    <header class="flex flex-wrap items-center justify-between gap-4 aiq-panel aiq-panel-interactive p-5 sm:p-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            System Activity Logs
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Review important activities performed inside AI-Q.
        </p>
    </div>
    <a
        href="<?php echo e(route('admin.activity-logs.export', request()->query())); ?>"
        class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white aiq-button aiq-button-primary">
        Export CSV
    </a>
    </header>

    <form method="GET" action="<?php echo e(route('admin.activity-logs.index')); ?>"
        class="rounded-xl border border-slate-200 bg-white p-4 aiq-panel">

        <div class="grid min-w-0 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <select name="action" class="w-full rounded-xl border-slate-300 text-sm aiq-field">
                <option value="">All Actions</option>
                <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($action); ?>"
                    <?php if(request('action')===$action): echo 'selected'; endif; ?>>
                    <?php echo e(str_replace('.', ' / ', $action)); ?>

                </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <input type="datetime-local" name="date_from"
                value="<?php echo e(request('date_from')); ?>"
                class="w-full rounded-xl border-slate-300 text-sm aiq-field">

            <input type="datetime-local" name="date_to"
                value="<?php echo e(request('date_to')); ?>"
                class="w-full rounded-xl border-slate-300 text-sm aiq-field">
        </div>

        <div class="mt-3 flex flex-wrap gap-3">
            <button class="rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white aiq-button aiq-button-primary">
                Apply Filters
            </button>

            <a href="<?php echo e(route('admin.activity-logs.index')); ?>"
                class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 aiq-button aiq-button-secondary">
                Clear
            </a>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white aiq-panel">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-5 py-4">Log ID</th>
                    <th class="px-5 py-4">Date & Time</th>
                    <th class="px-5 py-4">User</th>
                    <th class="px-5 py-4">Account ID</th>
                    <th class="px-5 py-4">Action</th>
                    <th class="px-5 py-4">Description</th>
                    <th class="px-5 py-4">Details</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-5 py-4 font-mono text-xs text-slate-600">
                        #<?php echo e($log->id); ?>

                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                        <?php echo e($log->created_at?->format('M d, Y h:i A')); ?>

                    </td>

                    <td class="px-5 py-4">
                        <p class="font-medium text-slate-900">
                            <?php echo e($log->user
                                    ? trim($log->user->fname . ' ' . $log->user->lname)
                                    : 'System / Deleted User'); ?>

                        </p>
                        <p class="text-xs text-slate-500">
                            <?php echo e($log->user?->email ?? '—'); ?>

                        </p>
                    </td>

                    <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                        <?php echo e($log->user
                            ? ($log->user->role === 'teacher'
                                ? ($log->user->teacher_id ?? '—')
                                : ($log->user->student_id ?? '—'))
                            : '—'); ?>

                    </td>

                    <td class="px-5 py-4">
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 aiq-badge">
                            <?php echo e($log->action); ?>

                        </span>
                    </td>

                    <td class="max-w-sm px-5 py-4 text-slate-600">
                        <?php echo e($log->description); ?>

                    </td>

                    <td class="max-w-xs px-5 py-4 text-xs text-slate-500">
                        <?php if(!empty($log->properties)): ?>
                            <?php $__currentLoopData = $log->properties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div>
                                    <span class="font-semibold text-slate-700"><?php echo e(str_replace('_', ' ', ucwords($key, '_'))); ?>:</span>
                                    <?php if(is_bool($value)): ?>
                                        <?php echo e($value ? 'Yes' : 'No'); ?>

                                    <?php elseif(is_array($value) || is_object($value)): ?>
                                        <?php echo e(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '—'); ?>

                                    <?php else: ?>
                                        <?php echo e($value ?? '—'); ?>

                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 aiq-panel">
                        No activity logs found.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/admin/activity-logs/index.blade.php ENDPATH**/ ?>