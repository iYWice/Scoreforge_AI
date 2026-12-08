<?php $__env->startSection('title', 'Student Performance'); ?>
<?php $__env->startSection('eyebrow', 'Student Review'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 lg:px-8 aiq-student-performance">

    
    <header class="rounded-2xl border border-slate-200 bg-white p-6 aiq-panel aiq-panel-interactive">
        <a
            href="<?php echo e(route('teacher.analytics.index')); ?>"
            class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
            ← Back to analytics
        </a>

        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-indigo-600">
                    Student Performance
                </p>

                <h1 class="mt-2 text-2xl font-extrabold text-slate-950 sm:text-3xl">
                    <?php echo e($student->fname); ?> <?php echo e($student->lname); ?>

                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Student ID: <?php echo e($student->student_id ?? 'Not provided'); ?>

                </p>
            </div>

            <div class="rounded-xl bg-slate-50 px-4 py-3 sm:text-right aiq-panel">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Completed exams
                </p>
                <p class="mt-1 text-2xl font-bold text-slate-900">
                    <?php echo e($attempts->count()); ?>

                </p>
            </div>
        </div>
    </header>

    
    <?php if(session('success')): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 aiq-alert aiq-alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 aiq-alert aiq-alert-error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 aiq-panel aiq-panel-interactive">
        <div>
            <h2 class="text-lg font-bold text-slate-900">
                Overall performance analysis
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Review the student’s completed exams from your classes.
            </p>
        </div>

        <form
            method="POST"
            action="<?php echo e(route('teacher.students.analysis.overall', $student)); ?>"
            data-ai-url="<?php echo e(route('teacher.students.analysis.overall.generate', $student)); ?>"
            class="mt-5 space-y-3">
            <?php echo csrf_field(); ?>

            <input
                type="hidden"
                name="method"
                value="manual"
                data-analysis-method>

            <textarea
                name="content"
                rows="5"
                required
                maxlength="10000"
                placeholder="Generate an AI draft or write your overall feedback here."
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 aiq-field"></textarea>

            <p data-ai-status class="text-sm text-slate-500" aria-live="polite"></p>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    data-generate-ai
                    class="inline-flex justify-center rounded-lg border border-indigo-200 px-4 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50 aiq-button aiq-button-secondary">
                    Generate AI Draft
                </button>

                <button
                    type="submit"
                    class="inline-flex justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 aiq-button aiq-button-success">
                    Send to Student
                </button>
            </div>
        </form>
    </section>

    
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-900">Exam history</h2>
            <p class="mt-1 text-sm text-slate-500">
                Review scores, topic performance, and exam-specific feedback.
            </p>
        </div>

        <div class="space-y-5">
            <?php $__empty_1 = true; $__currentLoopData = $attempts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attempt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $totalScore = (float) ($attempt->total_score ?? 0);
                    $score = (float) ($attempt->score ?? 0);
                    $percentage = $totalScore > 0
                        ? ($score / $totalScore) * 100
                        : 0;

                    $topicStats = $topicStatsByAttempt->get($attempt->id, collect());

                    $strengthTopics = $topicStats->filter(
                        fn ($topic) => $topic['percentage'] >= 75
                    );

                    $reviewTopics = $topicStats->filter(
                        fn ($topic) => $topic['percentage'] < 75
                    );
                ?>

                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white aiq-panel aiq-panel-interactive">
                    
                    <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                <?php echo e($attempt->exam?->subject?->name ?? 'No subject'); ?>

                            </p>

                            <h3 class="mt-1 text-lg font-bold text-slate-900">
                                <?php echo e($attempt->exam?->title ?? 'Exam unavailable'); ?>

                            </h3>

                            <p class="mt-1 text-sm text-slate-500">
                                Submitted
                                <?php echo e($attempt->submitted_at?->format('M d, Y g:i A') ?? 'Date unavailable'); ?>

                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:justify-end">
                            <div class="rounded-xl bg-slate-50 px-4 py-3 aiq-panel">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Score
                                </p>
                                <p class="mt-1 font-bold text-slate-900">
                                    <?php echo e($attempt->score ?? 0); ?> / <?php echo e($attempt->total_score ?? 0); ?>

                                </p>
                                <p class="text-sm font-semibold text-indigo-700">
                                    <?php echo e(number_format($percentage, 1)); ?>%
                                </p>
                            </div>

                            <a
                                href="<?php echo e(route('teacher.students.attempt-result', $attempt)); ?>"
                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                                View student result →
                            </a>
                        </div>
                    </div>

                    
                    <?php if(in_array($attempt->id, $latestAttemptIds, true)): ?>
                        <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 bg-slate-50 px-5 py-3 sm:px-6">
                            <?php if($attempt->retake_allowed): ?>
                                <span class="text-sm font-semibold text-emerald-700">
                                    Retry already allowed
                                </span>
                            <?php else: ?>
                                <form
                                    method="POST"
                                    action="<?php echo e(route('teacher.students.attempts.reset', $attempt)); ?>"
                                    onsubmit="return confirm('Allow this student to take this exam again? Their previous result will remain in history.');">
                                    <?php echo csrf_field(); ?>

                                    <button
                                        type="submit"
                                        class="text-sm font-semibold text-amber-700 hover:text-amber-900 aiq-button aiq-button-secondary">
                                        Reset / Allow Retry
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    
                    <div class="grid gap-4 border-t border-slate-100 p-5 sm:p-6 md:grid-cols-2">
                        <section class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-4 aiq-panel-interactive">
                            <h4 class="text-sm font-bold text-emerald-800">Strengths</h4>

                            <?php $__empty_2 = true; $__currentLoopData = $strengthTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="mt-3 flex items-start justify-between gap-3 text-sm">
                                    <span class="font-medium text-slate-800">
                                        <?php echo e($topic['topic']); ?>

                                    </span>
                                    <span class="shrink-0 whitespace-nowrap text-emerald-700">
                                        <?php echo e($topic['correct']); ?>/<?php echo e($topic['total']); ?>

                                        · <?php echo e(number_format($topic['percentage'], 1)); ?>%
                                    </span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <p class="mt-2 text-sm text-slate-500">
                                    No topics reached 75% on this exam.
                                </p>
                            <?php endif; ?>
                        </section>

                        <section class="rounded-xl border border-amber-100 bg-amber-50/50 p-4 aiq-panel-interactive">
                            <h4 class="text-sm font-bold text-amber-800">
                                Areas for review
                            </h4>

                            <?php $__empty_2 = true; $__currentLoopData = $reviewTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                <div class="mt-3 flex items-start justify-between gap-3 text-sm">
                                    <span class="font-medium text-slate-800">
                                        <?php echo e($topic['topic']); ?>

                                    </span>
                                    <span class="shrink-0 whitespace-nowrap text-amber-700">
                                        <?php echo e($topic['correct']); ?>/<?php echo e($topic['total']); ?>

                                        · <?php echo e(number_format($topic['percentage'], 1)); ?>%
                                    </span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                <p class="mt-2 text-sm text-slate-500">
                                    No topics fell below 75% on this exam.
                                </p>
                            <?php endif; ?>
                        </section>

                        <?php if($topicStats->isEmpty()): ?>
                            <p class="text-sm text-slate-500 md:col-span-2">
                                Topic analysis isn’t available because this exam’s questions don’t have topic labels.
                            </p>
                        <?php endif; ?>
                    </div>

                    
                    <div class="border-t border-slate-100 p-5 sm:p-6">
                        <h4 class="text-sm font-bold text-slate-900">
                            Send feedback for this exam
                        </h4>

                        <form
                            method="POST"
                            action="<?php echo e(route('teacher.students.analysis.exam', [$student, $attempt])); ?>"
                            data-ai-url="<?php echo e(route('teacher.students.analysis.exam.generate', [$student, $attempt])); ?>"
                            class="mt-3 space-y-3">
                            <?php echo csrf_field(); ?>

                            <input
                                type="hidden"
                                name="method"
                                value="manual"
                                data-analysis-method>

                            <textarea
                                name="content"
                                rows="4"
                                required
                                maxlength="10000"
                                placeholder="Generate an AI draft or write feedback for this exam here."
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 aiq-field"></textarea>

                            <p data-ai-status class="text-sm text-slate-500" aria-live="polite"></p>

                            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    data-generate-ai
                                    class="inline-flex justify-center rounded-lg border border-indigo-200 px-4 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50 aiq-button aiq-button-secondary">
                                    Generate AI Draft
                                </button>

                                <button
                                    type="submit"
                                    class="inline-flex justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 aiq-button aiq-button-success">
                                    Send to Student
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center aiq-panel">
                    <p class="text-sm font-medium text-slate-700">
                        No completed exams from your classes yet.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section>
        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-900">
                Analysis drafts and sent feedback
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Review saved drafts or see feedback already sent to the student.
            </p>
        </div>

        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $analyses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $analysis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 aiq-panel aiq-panel-interactive">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <strong class="text-sm text-slate-900">
                            <?php echo e($analysis->scope === 'overall'
                                ? 'Overall student analysis'
                                : ($analysis->attempt?->exam?->title ?? 'Exam analysis')); ?>

                        </strong>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?php echo e($analysis->sent_at
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-amber-50 text-amber-700'); ?>>
                            <?php echo e($analysis->sent_at ? 'Sent to student' : 'Private draft'); ?>

                        </span>
                    </div>

                    <?php if(!$analysis->sent_at): ?>
                        <form
                            method="POST"
                            action="<?php echo e(route('teacher.performance-analyses.update', $analysis)); ?>"
                            class="space-y-3">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>

                            <textarea
                                name="content"
                                rows="5"
                                required
                                maxlength="10000"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 aiq-field"><?php echo e($analysis->content); ?></textarea>

                            <button
                                type="submit"
                                class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 aiq-button aiq-button-secondary">
                                Save Changes
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="<?php echo e(route('teacher.performance-analyses.send', $analysis)); ?>"
                            class="mt-3">
                            <?php echo csrf_field(); ?>

                            <button
                                type="submit"
                                class="rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 aiq-button aiq-button-success">
                                Send to Student
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="whitespace-pre-line text-sm leading-6 text-slate-700">
                            <?php echo e($analysis->content); ?>

                        </p>

                        <p class="mt-3 text-xs text-slate-400">
                            Sent <?php echo e($analysis->sent_at->format('M d, Y g:i A')); ?>

                        </p>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500 aiq-panel">
                    No analyses created yet.
                </p>
            <?php endif; ?>
        </div>
    </section>

    <script>
        document.addEventListener('click', async function (event) {
            const button = event.target.closest('[data-generate-ai]');
            if (!button) return;

            const form = button.closest('form');
            const textarea = form.querySelector('textarea[name="content"]');
            const method = form.querySelector('[data-analysis-method]');
            const status = form.querySelector('[data-ai-status]');
            const token = form.querySelector('input[name="_token"]')?.value;

            button.disabled = true;
            button.textContent = 'Generating…';

            if (status) {
                status.textContent = 'Generating draft. Please wait.';
            }

            try {
                const response = await fetch(form.dataset.aiUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Could not generate the AI draft.');
                }

                textarea.value = data.content;
                textarea.dispatchEvent(new Event('input', { bubbles: true }));

                if (method) {
                    method.value = 'ai';
                }

                if (status) {
                    status.textContent = 'Draft added. Review or edit it, then send it to the student.';
                }
            } catch (error) {
                if (status) {
                    status.textContent = error.message;
                }
            } finally {
                button.disabled = false;
                button.textContent = 'Generate AI Draft';
            }
        });
    </script>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/teacher/students/performance.blade.php ENDPATH**/ ?>