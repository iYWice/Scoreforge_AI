<?php $__env->startSection('title', 'Student Overview'); ?>
<?php $__env->startSection('eyebrow', 'Student Workspace'); ?>

<?php $__env->startSection('content'); ?>

<?php

$averageScore = $analytics
? (float) $analytics->average_score
: 0;

$improvementRate = $analytics
? (float) $analytics->improvement_rate
: 0;

$safeAverage = max(0, min(100, $averageScore));

$subjects = collect($performance['subjects'] ?? []);

$weakTopics = collect($performance['weak_topics'] ?? [])
->take(5);

$strongTopics = collect($performance['strong_topics'] ?? [])
->take(5);

$strongestTopic = $strongTopics->first();
$weakestTopic = $weakTopics->first();

?>


<div
    x-data="{
        examPanel: false,
        performanceOpen: true
    }"
    class="space-y-10 aiq-student-dashboard">

    <section class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Name</p>
            <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e(trim(auth()->user()->fname.' '.auth()->user()->lname) ?: auth()->user()->name); ?></p>
        </div>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">ID</p>
            <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e(auth()->user()->student_id ?? '—'); ?></p>
        </div>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Department</p>
            <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e($studentDepartments->join(', ') ?: '—'); ?></p>
        </div>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Role</p>
            <p class="mt-1 text-sm font-bold text-slate-800">Student</p>
        </div>
    </section>

    
    
    

    <section class="border-b border-slate-200 pb-8 aiq-panel aiq-panel-interactive p-5 sm:p-6">

        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-[10px] font-extrabold uppercase
                          tracking-[0.22em] text-indigo-600">
                    Academic Pulse
                </p>

                <h1 class="mt-2 text-3xl font-black tracking-[-0.055em]
                           text-slate-950 sm:text-4xl">

                    Good day, <?php echo e(auth()->user()->fname); ?>.

                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                    Track your examination performance, identify areas
                    for improvement, and access your assessments.
                </p>

            </div>


            <div class="flex flex-wrap items-center gap-3">

                <div class="hidden text-right sm:block">

                    <p class="text-[9px] font-extrabold uppercase
                              tracking-[0.18em] text-slate-400">
                        Today
                    </p>

                    <p class="mt-1 text-xs font-bold text-slate-700">
                        <?php echo e(now()->format('F d, Y')); ?>

                    </p>

                </div>


                <button
                    type="button"
                    @click="examPanel = !examPanel"
                    class="group inline-flex items-center gap-2
                           rounded-xl bg-indigo-600 px-4 py-2.5
                           text-xs font-bold text-white
                           shadow-sm transition-all duration-200
                           hover:-translate-y-0.5 hover:bg-indigo-500
                           hover:shadow-lg hover:shadow-indigo-500/20
                           active:translate-y-0 active:scale-95 aiq-button aiq-button-primary">

                    Take Exam

                    <span
                        class="transition-transform duration-200"
                        :class="examPanel ? 'rotate-45' : 'group-hover:translate-x-0.5'">
                        →
                    </span>

                </button>

                <!-- <a
                    href="<?php echo e(route('student.exam-history.export')); ?>"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700 aiq-button aiq-button-secondary">
                    Download my results
                    <span aria-hidden="true">↓</span>
                </a> -->

                <a
                    href="<?php echo e(route('student.exam-history.export', ['format' => 'pdf'])); ?>"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700 aiq-button aiq-button-secondary">
                    PDF dashboard
                </a>

                <button
                    type="button"
                    data-dashboard-excel-url="<?php echo e(route('student.exam-history.export', ['format' => 'xlsx'])); ?>"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-700 aiq-button aiq-button-secondary">
                    Excel dashboard
                </button>
            </div>

        </div>

    </section>



    
    
    

    <section
        x-cloak
        x-show="examPanel"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-3"
        class="overflow-hidden border border-indigo-200
               bg-indigo-50/50 aiq-panel">


        <div class="grid lg:grid-cols-[1fr_430px]">

            <div class="p-6 sm:p-8">

                <p class="text-[10px] font-extrabold uppercase
                          tracking-[0.2em] text-indigo-600">
                    Examination Access
                </p>

                <h2 class="mt-2 text-xl font-black
                           tracking-tight text-slate-950">
                    Enter your exam code
                </h2>

                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-500">
                    Use the unique examination code provided by your
                    instructor to access an available assessment.
                </p>

            </div>


            <div class="border-t border-indigo-100 bg-white
                        p-6 lg:border-l lg:border-t-0">

                <?php if(session('error')): ?>

                <div class="mb-4 border border-rose-200
                                bg-rose-50 px-3.5 py-2.5
                                text-xs font-semibold text-rose-700 aiq-alert aiq-alert-error">

                    <?php echo e(session('error')); ?>


                </div>

                <?php endif; ?>


                <form
                    method="POST"
                    action="<?php echo e(route('student.exam.start')); ?>"
                    class="space-y-3">

                    <?php echo csrf_field(); ?>


                    <label
                        for="exam_code"
                        class="block text-[9px] font-extrabold
                               uppercase tracking-[0.16em]
                               text-slate-500">

                        Exam Code

                    </label>


                    <div class="flex min-w-0 flex-col gap-2 sm:flex-row">

                        <input
                            type="text"
                            id="exam_code"
                            name="exam_code"
                            placeholder="EXAM-8920"
                            autocomplete="off"
                            autocapitalize="characters"
                            spellcheck="false"
                            maxlength="20"
                            oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '')"
                            required
                            class="min-w-0 flex-1 rounded-xl border
                                   border-slate-200 bg-slate-50
                                   px-4 py-3 font-mono text-sm
                                   font-black uppercase tracking-[0.12em]
                                   text-slate-800 outline-none
                                   transition-all
                                   placeholder:font-sans
                                   placeholder:font-medium
                                   placeholder:tracking-normal
                                   placeholder:text-slate-300
                                   focus:border-indigo-400
                                   focus:bg-white
                                   focus:ring-4
                                   focus:ring-indigo-100/60 aiq-field">


                        <button
                            type="submit"
                            class="group inline-flex shrink-0
                                   items-center justify-center gap-2
                                   rounded-xl bg-slate-950
                                   px-5 py-3 text-xs font-bold
                                   text-white transition-all
                                   hover:bg-indigo-600
                                   active:scale-95 aiq-button aiq-button-primary w-full sm:w-auto">

                            Continue

                            <span class="transition-transform
                                         group-hover:translate-x-1">
                                →
                            </span>

                        </button>

                    </div>

                    <p class="text-[10px] font-medium text-slate-400">
                        Use the code shown in your class or by your teacher. Codes are case-insensitive.
                    </p>

                </form>

            </div>

        </div>

    </section>



    
    
    

    <section>

        <div class="grid grid-cols-2 gap-x-6 gap-y-7
                    border-y border-slate-200 py-7
                    lg:grid-cols-4 aiq-panel p-5 sm:p-6">


            
            <div class="border-r border-slate-200 pr-5">

                <p class="text-[9px] font-extrabold uppercase
                          tracking-[0.18em] text-slate-400">
                    Average
                </p>

                <p class="mt-2 text-4xl font-black
                          tracking-[-0.06em] text-slate-950">

                    <?php echo e(number_format($averageScore, 1)); ?>


                    <span class="text-lg text-slate-300">
                        %
                    </span>

                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Overall performance
                </p>

            </div>



            
            <div class="border-r border-slate-200 pr-5">

                <p class="text-[9px] font-extrabold uppercase
                          tracking-[0.18em] text-slate-400">
                    Improvement
                </p>

                <p class="mt-2 text-4xl font-black
                          tracking-[-0.06em]
                          <?php echo e($improvementRate > 0
                                ? 'text-emerald-600'
                                : ($improvementRate < 0
                                    ? 'text-rose-600'
                                    : 'text-slate-950')); ?>">

                    <?php if($improvementRate > 0): ?>
                    +
                    <?php endif; ?>

                    <?php echo e(number_format($improvementRate, 1)); ?>


                    <span class="text-lg opacity-40">
                        %
                    </span>

                </p>

                <p class="mt-1 text-xs text-slate-400">
                    From previous exam
                </p>

            </div>



            
            <div class="border-r border-slate-200 pr-5">

                <p class="text-[9px] font-extrabold uppercase
                          tracking-[0.18em] text-slate-400">
                    Exams Taken
                </p>

                <p class="mt-2 text-4xl font-black
                          tracking-[-0.06em] text-slate-950">
                    <?php echo e($attempts->count()); ?>

                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Completed assessments
                </p>

            </div>



            
            <div>

                <p class="text-[9px] font-extrabold uppercase
                          tracking-[0.18em] text-slate-400">
                    Rank
                </p>

                <p class="mt-2 text-4xl font-black
                          tracking-[-0.06em] text-indigo-600">

                    <?php echo e($analytics?->rank_position
                        ? '#' . $analytics->rank_position
                        : '—'); ?>


                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Based on average
                </p>

            </div>

        </div>

    </section>



    
    
    

    <section aria-label="Academic overview" class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <article class="rounded-2xl border border-indigo-100 bg-indigo-50 p-5">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-indigo-600">Predicted score</p>
            <p class="mt-2 text-3xl font-black text-indigo-950">
                <?php echo e($prediction ? number_format((float) $prediction->predicted_score, 1).'%' : '—'); ?>

            </p>
        </article>

        <article class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-emerald-700">Readiness</p>
            <p class="mt-2 text-3xl font-black text-emerald-950">
                <?php echo e($readiness ? number_format((float) $readiness->readiness_score, 1).'%' : '—'); ?>

            </p>
        </article>

        <article class="rounded-2xl border border-sky-100 bg-sky-50 p-5">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-sky-700">Strongest topic</p>
            <p class="mt-2 truncate text-lg font-black text-sky-950">
                <?php echo e($strongestTopic['topic'] ?? '—'); ?>

            </p>
        </article>

        <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-amber-700">Priority topic</p>
            <p class="mt-2 truncate text-lg font-black text-amber-950">
                <?php echo e($weakestTopic['topic'] ?? '—'); ?>

            </p>
        </article>
    </section>

    
    
    

    <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">


        
        <div class="border border-slate-200 bg-white
                    p-6 lg:col-span-8 aiq-panel aiq-panel-interactive">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <p class="text-[10px] font-extrabold uppercase
                              tracking-[0.2em] text-indigo-600">
                        Your Performance
                    </p>

                    <h2 class="mt-2 text-lg font-extrabold text-slate-950">
                        Subject overview
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Average examination performance by subject.
                    </p>

                </div>


                <!-- <button
                    type="button"
                    @click="performanceOpen = !performanceOpen"
                    class="rounded-lg px-2 py-1 text-xs font-bold
                           text-slate-400 transition-all
                           hover:bg-slate-100 hover:text-slate-700
                           active:scale-95 aiq-button aiq-button-secondary">

                    <span x-text="performanceOpen ? 'Hide' : 'Show'"></span>

                </button> -->

            </div>



            <div
                x-show="performanceOpen"
                x-collapse
                class="mt-7">


                <?php if($subjects->isNotEmpty()): ?>

                <div class="space-y-6">

                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php

                    $subjectPercentage =
                    (float) $subject['average_percentage'];

                    $safeSubjectPercentage =
                    max(0, min(100, $subjectPercentage));

                    ?>


                    <div>

                        <div class="mb-2 flex items-end
                                            justify-between gap-4">

                            <div>

                                <p class="text-xs font-bold
                                                  text-slate-750">
                                    <?php echo e($subject['subject_name']); ?>

                                </p>

                                <p class="mt-1 text-[10px]
                                                  font-semibold text-slate-400">

                                    <?php echo e($subject['attempts']); ?>


                                    <?php echo e(\Illuminate\Support\Str::plural(
                                                'exam',
                                                $subject['attempts']
                                            )); ?>


                                </p>

                            </div>


                            <span class="text-sm font-black
                                                 text-slate-900">
                                <?php echo e(number_format($subjectPercentage, 1)); ?>%
                            </span>

                        </div>


                        <div class="h-1.5 overflow-hidden bg-slate-100">

                            <div
                                class="h-full bg-indigo-600
                                               transition-all duration-1000"
                                style="width: <?php echo e($safeSubjectPercentage); ?>%">
                            </div>

                        </div>

                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>

                <?php else: ?>

                <div class="border-y border-slate-100 py-10 text-center">

                    <p class="text-sm font-bold text-slate-600">
                        No subject performance yet.
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Complete an examination to begin tracking
                        your performance.
                    </p>

                </div>

                <?php endif; ?>

            </div>

        </div>



        
        <div class="bg-slate-950 p-6 text-white
                    lg:col-span-4 aiq-panel-interactive">

            <p class="text-[10px] font-extrabold uppercase
                      tracking-[0.2em] text-indigo-400">
                Academic Focus
            </p>

            <h2 class="mt-2 text-lg font-extrabold">
                Performance signals
            </h2>

            <p class="mt-1 text-sm leading-6 text-slate-400">
    Topic accuracy from completed exams. Counts are shown to give each percentage context.
</p>


            <div class="mt-8 space-y-6">


                
                <div>

                    <p class="text-[9px] font-extrabold uppercase
                              tracking-[0.16em] text-emerald-400">
                        Strongest
                    </p>

                    <?php if($strongestTopic): ?>

                    <div>
    <p class="text-sm font-bold text-white">
        <?php echo e($strongestTopic['topic']); ?>

    </p>
    <p class="mt-1 text-[10px] text-slate-400">
        <?php echo e($strongestTopic['correct']); ?> of <?php echo e($strongestTopic['total']); ?> correct
    </p>
</div>

                    <?php else: ?>

                    <p class="mt-2 text-sm text-slate-500">
                        No topic data yet.
                    </p>

                    <?php endif; ?>

                </div>



                <div class="border-t border-slate-800"></div>



                
                <div>

                    <p class="text-[9px] font-extrabold uppercase
                              tracking-[0.16em] text-rose-400">
                        Focus Next
                    </p>

                    <?php if($weakestTopic): ?>

                    <div>
    <p class="text-sm font-bold text-white">
        <?php echo e($weakestTopic['topic']); ?>

    </p>
    <p class="mt-1 text-[10px] text-slate-400">
        <?php echo e($weakestTopic['incorrect']); ?> of <?php echo e($weakestTopic['total']); ?> incorrect
    </p>
</div>

                    <?php else: ?>

                    <p class="mt-2 text-sm text-slate-500">
                        No topic data yet.
                    </p>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>



    
    
    

    <?php if($weakTopics->isNotEmpty() || $strongTopics->isNotEmpty()): ?>

    <section>

        <div class="mb-5">

            <p class="text-[10px] font-extrabold uppercase
                          tracking-[0.2em] text-slate-400">
                Topic Analysis
            </p>

            <h2 class="mt-1 text-lg font-extrabold text-slate-950">
                Strengths and areas for review
            </h2>

        </div>


        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">


            
            <div class="border-t-2 border-rose-500 bg-white aiq-panel-interactive">

                <div class="border-b border-slate-200 px-5 py-4">

                    <p class="text-[9px] font-extrabold uppercase
                                  tracking-[0.16em] text-rose-600">
                        Areas for Review
                    </p>

                </div>


                <div class="divide-y divide-slate-100">

                    <?php $__empty_1 = true; $__currentLoopData = $weakTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <div
                        class="flex items-center justify-between
                                       gap-4 px-5 py-4
                                       transition-colors
                                       hover:bg-rose-50/40">

                        <div>

                            <p class="text-xs font-bold text-slate-750">
                                <?php echo e($topic['topic']); ?>

                            </p>

                            <p class="mt-1 text-[10px] text-slate-400">
                                <?php echo e($topic['incorrect']); ?>

                                incorrect out of
                                <?php echo e($topic['total']); ?>

                            </p>

                        </div>


                        <span class="text-xs font-black text-rose-600">
                            <?php echo e(number_format($topic['percentage'], 1)); ?>%
                        </span>

                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="px-5 py-8 text-center
                                        text-xs text-slate-400">
                        No weak topics identified.
                    </div>

                    <?php endif; ?>

                </div>

            </div>



            
            <div class="border-t-2 border-emerald-500 bg-white aiq-panel-interactive">

                <div class="border-b border-slate-200 px-5 py-4">

                    <p class="text-[9px] font-extrabold uppercase
                                  tracking-[0.16em] text-emerald-600">
                        Strong Areas
                    </p>

                </div>


                <div class="divide-y divide-slate-100">

                    <?php $__empty_1 = true; $__currentLoopData = $strongTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <div
                        class="flex items-center justify-between
                                       gap-4 px-5 py-4
                                       transition-colors
                                       hover:bg-emerald-50/40">

                        <div>

                            <p class="text-xs font-bold text-slate-750">
                                <?php echo e($topic['topic']); ?>

                            </p>

                            <p class="mt-1 text-[10px] text-slate-400">
                                <?php echo e($topic['correct']); ?>

                                correct out of
                                <?php echo e($topic['total']); ?>

                            </p>

                        </div>


                        <span class="text-xs font-black
                                             text-emerald-600">
                            <?php echo e(number_format($topic['percentage'], 1)); ?>%
                        </span>

                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <div class="px-5 py-8 text-center
                                        text-xs text-slate-400">
                        No strong topics identified.
                    </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

    <?php endif; ?>



    
    
    

    <section class="rounded-xl border border-slate-200 bg-white p-5 aiq-panel aiq-panel-interactive">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-600">Leaderboard</p>
                <h2 class="mt-1 text-lg font-extrabold text-slate-950">Top student performers</h2>
            </div>
            <span class="text-xs font-bold text-slate-400">Based on average score</span>
        </div>

        <div class="mt-5 grid gap-2">
            <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ranked): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isCurrentStudent = (int) $ranked->student_id === (int) auth()->id();
                    $rank = $ranked->rank_position ?: $loop->iteration;
                ?>
                <div class="flex items-center gap-3 rounded-xl border px-4 py-3 <?php echo e($isCurrentStudent ? 'border-indigo-300 bg-indigo-50' : 'border-slate-100 bg-slate-50/60'); ?>">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full <?php echo e($rank <= 3 ? 'bg-amber-100 text-amber-700' : 'bg-white text-slate-600'); ?> text-xs font-black">#<?php echo e($rank); ?></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-900">
                            <?php echo e(trim(($ranked->student?->fname ?? '').' '.($ranked->student?->lname ?? '')) ?: 'Student'); ?>

                            <?php if($isCurrentStudent): ?><span class="ml-1 text-xs font-semibold text-indigo-600">(You)</span><?php endif; ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-slate-950"><?php echo e(number_format((float) $ranked->average_score, 1)); ?>%</p>
                        <p class="text-[10px] text-slate-400"><?php echo e($ranked->total_attempts); ?> attempts</p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="py-8 text-center text-sm text-slate-500">No completed leaderboard data yet.</p>
            <?php endif; ?>
        </div>
    </section>



    
    
    

    
<section>
    <div class="mb-5 flex items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-400">
                Examination History
            </p>

            <h2 class="mt-1 text-lg font-extrabold text-slate-950">
                Recent examinations
            </h2>

            <a
                href="<?php echo e(route('student.exam.history')); ?>"
                class="mt-2 inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                View all history →
            </a>
        </div>

        <span class="text-xs font-bold text-slate-400 aiq-badge">
            <?php echo e($attempts->count()); ?>

            <?php echo e(\Illuminate\Support\Str::plural('exam', $attempts->count())); ?>

        </span>
    </div>

    <div class="mt-4 grid gap-3">
        <?php $__empty_1 = true; $__currentLoopData = $attempts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attempt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $passingScore = $attempt->exam?->passing_score ?? 0;
                $passed = ($attempt->score ?? 0) >= $passingScore;

                $attemptPercentage = ($attempt->total_score ?? 0) > 0
                    ? (($attempt->score ?? 0) / $attempt->total_score) * 100
                    : null;
            ?>

            <div class="group grid gap-4 border border-slate-200 bg-white p-4 transition-colors hover:bg-white sm:grid-cols-[minmax(0,1fr)_120px_140px] sm:items-center aiq-panel aiq-panel-interactive">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-850">
                            <?php echo e($attempt->exam?->title ?? 'Exam unavailable'); ?>

                        </h3>

                        <span class="inline-flex rounded-full px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wider <?php echo e($passed ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'); ?>">
                            <?php echo e($passed ? 'Passed' : 'Failed'); ?>

                        </span>
                    </div>

                    <p class="mt-1 text-xs text-slate-400">
                        <?php echo e($attempt->exam?->subject?->name ?? 'No subject'); ?>

                        <span class="mx-1 text-slate-300">·</span>
                        <?php echo e($attempt->submitted_at
                            ? \Carbon\Carbon::parse($attempt->submitted_at)->format('M d, Y h:i A')
                            : 'Date unavailable'); ?>

                    </p>
                </div>

                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.15em] text-slate-400">
                        Score
                    </p>
                    <p class="mt-1 text-xs font-black text-slate-750">
                        <?php echo e($attempt->score ?? 0); ?> / <?php echo e($attempt->total_score ?? '—'); ?>

                    </p>
                </div>

                <div class="sm:text-right">
                    <?php if($attemptPercentage !== null): ?>
                        <p class="text-lg font-black <?php echo e($passed ? 'text-emerald-600' : 'text-rose-600'); ?>">
                            <?php echo e(number_format($attemptPercentage, 1)); ?>%
                        </p>
                    <?php else: ?>
                        <p class="text-lg font-black text-slate-400">—</p>
                    <?php endif; ?>

                    <a
                        href="<?php echo e(route('student.exam.result', $attempt)); ?>"
                        class="mt-1 inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800 aiq-button aiq-button-secondary">
                        View result →
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="border-b border-slate-200 py-14 text-center aiq-panel">
                <p class="text-sm font-bold text-slate-600">
                    No examinations completed yet.
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Enter an exam code to take your first examination.
                </p>

                <button
                    type="button"
                    @click="examPanel = true; window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="mt-4 text-xs font-bold text-indigo-600 transition-colors hover:text-indigo-800 aiq-button aiq-button-secondary">
                    Enter Exam Code →
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>



    
    
    

    <section class="border border-slate-200 bg-white aiq-panel aiq-panel-interactive">

        <div class="grid lg:grid-cols-[240px_1fr]">


            <div class="border-b border-slate-200
                        p-6 lg:border-b-0 lg:border-r">

                <p class="text-[10px] font-extrabold uppercase
                          tracking-[0.2em] text-indigo-600">
                    Learning Recommendation
                </p>

                <h2 class="mt-2 text-lg font-extrabold text-slate-950">
                    What to review next
                </h2>

                <p class="mt-2 text-xs leading-5 text-slate-400">
                    Generated from your examination performance data.
                </p>

            </div>


            <div class="p-6">

                <?php if($latestRecommendation): ?>

                <?php if($latestRecommendation->subject): ?>

                <p class="mb-3 text-[9px] font-extrabold uppercase
                                  tracking-[0.16em] text-slate-400">

                    <?php echo e($latestRecommendation->subject->name); ?>


                </p>

                <?php endif; ?>


                <p class="max-w-3xl text-sm font-medium
                              leading-7 text-slate-700">

                    <?php echo e($latestRecommendation->recommendation_text); ?>


                </p>

                <?php else: ?>

                <p class="text-sm font-medium text-slate-500">
                    Complete an examination to receive a personalized
                    learning recommendation.
                </p>

                <?php endif; ?>

            </div>

        </div>

    </section>



    
    
    

    <section class="border-t border-slate-200 pt-7 aiq-action-bar p-5">

        <div class="flex flex-col gap-4
                    sm:flex-row sm:items-center
                    sm:justify-between">

            <div>

                <div class="flex items-center gap-2">

                    <span class="flex h-6 w-6 items-center
                                 justify-center rounded-md
                                 bg-indigo-50 text-xs
                                 font-black text-indigo-600">
                        ◆
                    </span>

                    <p class="text-[10px] font-extrabold uppercase
                              tracking-[0.2em] text-indigo-600">
                        AI-Q Insights
                    </p>

                </div>


                <p class="mt-2 max-w-xl text-sm text-slate-500">
                    AI-assisted interpretation and personalized academic
                    insights will appear here after Gemini integration.
                </p>

            </div>


            <span
                class="w-fit rounded-full bg-slate-100
                       px-3 py-1.5 text-[9px]
                       font-extrabold uppercase
                       tracking-[0.15em] text-slate-400 aiq-badge">

                Gemini Integration Next

            </span>

        </div>

    </section>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/student/dashboard.blade.php ENDPATH**/ ?>