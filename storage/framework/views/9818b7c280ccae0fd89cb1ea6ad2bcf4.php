<?php $__env->startSection('title', 'Performance Analytics'); ?>
<?php $__env->startSection('eyebrow', 'Analytics Workspace'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .aiq-analytics-page { --aiq-purple:#7047df; --aiq-ink:#292437; --aiq-pink:#f4a8e9; --aiq-yellow:#ffe16a; color:var(--aiq-ink); }
    .analytics-hero { border:1.5px solid #33253f !important; border-radius:14px; padding:22px; background:linear-gradient(120deg,#ffe16a,#fff1b5 55%,#f2eaff); box-shadow:5px 6px 0 #33253f; }
    .analytics-hero h1 { color:#292437 !important; }
    .analytics-tabs { border-color:#ddd4e8 !important; }
    .analytics-tabs button,.analytics-tabs a { transition:transform .18s,color .18s; }
    .analytics-tabs button:hover,.analytics-tabs a:hover { transform:translateY(-2px); color:#7047df !important; }
    .analytics-tabs [x-show] { background:#ffe16a !important; }
    .analytics-tabs .rounded-full { background:#f1eaff !important; color:#5937bd; }
    .aiq-analytics-page .border.border-slate-200.bg-white { border:1.5px solid #382d43 !important; border-radius:12px; background:#fffdf8 !important; box-shadow:0 4px 0 #382d43; transition:transform .2s,box-shadow .2s; }
    .aiq-analytics-page .border.border-slate-200.bg-white:hover { transform:translateY(-3px); box-shadow:0 7px 0 #382d43; }
    .aiq-analytics-page [data-aiq-tilt] { --tilt-x:0deg; --tilt-y:0deg; transform:perspective(1000px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)); transform-style:preserve-3d; transition:transform .16s ease,box-shadow .2s; }
    .analytics-metric-grid > div { --tilt-x:0deg; --tilt-y:0deg; min-height:112px; padding:14px; border:1.5px solid #382d43; border-radius:10px; background:#fff; box-shadow:0 4px 0 #382d43; }
    .analytics-metric-grid > div:nth-child(2) { background:#fff2bd; }
    .analytics-metric-grid > div:nth-child(3) { background:#f9e4f6; }
    .analytics-metric-grid > div:nth-child(4) { background:#e7f3e5; }
    .analytics-metric-grid > div:hover { transform:perspective(1000px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)) translateY(-4px); box-shadow:0 8px 0 #382d43; }
    .aiq-analytics-page [class~="bg-slate-950"] { border:1.5px solid #30243e; border-radius:13px; background:linear-gradient(145deg,#7047df,#5230b5) !important; box-shadow:5px 6px 0 #30243e; }
    .aiq-analytics-page [class~="bg-slate-950"] h2,.aiq-analytics-page [class~="bg-slate-950"] h3 { color:#fff !important; }
    .aiq-analytics-page [class~="bg-slate-950"] .text-indigo-400 { color:#ffe16a !important; }
    .aiq-analytics-page [class~="bg-slate-950"] .text-slate-500,.aiq-analytics-page [class~="bg-slate-950"] .text-slate-400 { color:#e1d8ff !important; }
    .aiq-analytics-page table thead { background:#f2eaff !important; color:#5937bd !important; }
    .aiq-analytics-page table tbody tr { transition:background .18s; }
    .aiq-analytics-page table tbody tr:hover { background:#fff8dd; }
    .aiq-analytics-page input { border-radius:9px; }
    @media(max-width:640px){.analytics-hero{padding:16px}.analytics-metric-grid > div{min-height:98px;padding:10px}}
    @media(prefers-reduced-motion:reduce){.aiq-analytics-page *,.aiq-analytics-page *::before,.aiq-analytics-page *::after{transition-duration:.01ms!important;animation-duration:.01ms!important}}
</style>
<?php
$totalStudents = collect($studentRankings)->count();

$improvingCount = collect($improvingStudents)->count();
$decliningCount = collect($decliningStudents)->count();

$safeAverage = max(0, min(100, (float) $averageScore));
$safePassRate = max(0, min(100, (float) $passRate));
$examChartLabels = collect($examPerformance)->pluck('label')->values();
$examChartAverage = collect($examPerformance)->pluck('average')->values();
$examChartHighest = collect($examPerformance)->pluck('highest')->values();
$examChartLowest = collect($examPerformance)->pluck('lowest')->values();
?>


<div
    x-data="{
        section: 'performance',
        studentSearch: '',
        studentFilter: 'all',
        chartType: 'bar',
        selectedScope: <?php echo \Illuminate\Support\Js::from($selectedScope)->toHtml() ?>
    }"
    class="aiq-analytics-page space-y-8">


    
    
    

    <section class="analytics-hero border-b border-slate-200 pb-8">


        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

            <div>

                <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-indigo-600">
                    Academic Performance
                </p>

                <h1
                    class="mt-2 text-3xl font-black tracking-[-0.055em]
                           text-slate-950 sm:text-4xl">
                    Performance Analytics
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                    Monitor examination outcomes, student performance,
                    score distribution and changes in academic performance.
                </p>

            </div>


            <div class="flex items-center gap-5">

                <div class="text-right">

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Completed Attempts
                    </p>

                    <p class="mt-1 text-xl font-black text-slate-950">
                        <?php echo e($totalAttempts); ?>

                    </p>

                </div>

                <div class="h-9 w-px bg-slate-200"></div>

                <div class="text-right">

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Students
                    </p>

                    <p class="mt-1 text-xl font-black text-slate-950">
                        <?php echo e($totalStudents); ?>

                    </p>

                </div>

            </div>

        </div>

    </section>



    
    
    

    <nav aria-label="Analytics sections" class="analytics-tabs sticky top-0 z-20 flex items-center gap-1 overflow-x-auto border-b border-slate-200 bg-[#fffdf8]/95 px-2 backdrop-blur">

        <button
            type="button"
            @click="section = 'performance'"
            :class="section === 'performance'
                ? 'text-indigo-700'
                : 'text-slate-500 hover:text-slate-950'"
            class="relative shrink-0 px-4 py-4 text-xs font-bold
                   transition-all active:scale-95 aiq-button aiq-button-secondary">

            Performance

            <span
                x-show="section === 'performance'"
                class="absolute inset-x-3 bottom-0 h-[2px] bg-indigo-600">
            </span>

        </button>


        <button
            type="button"
            @click="section = 'students'"
            :class="section === 'students'
                ? 'text-indigo-700'
                : 'text-slate-500 hover:text-slate-950'"
            class="relative shrink-0 px-4 py-4 text-xs font-bold
                   transition-all active:scale-95 aiq-button aiq-button-secondary">

            Students

            <span
                class="ml-1 rounded-full bg-slate-100
                       px-2 py-0.5 text-[9px]">
                <?php echo e($totalStudents); ?>

            </span>

            <span
                x-show="section === 'students'"
                class="absolute inset-x-3 bottom-0 h-[2px] bg-indigo-600">
            </span>

        </button>


        <?php if(Route::has('teacher.analytics.predictions')): ?>

        <a
            href="<?php echo e(route('teacher.analytics.predictions')); ?>"
            class="group relative shrink-0 px-4 py-4
                       text-xs font-bold text-slate-500
                       transition-all hover:text-indigo-600
                       active:scale-95 aiq-button aiq-button-secondary">

            Predictions

            <span
                class="ml-1 inline-block transition-transform
                           group-hover:translate-x-1">
                ↗
            </span>

        </a>
        <a
            href="<?php echo e(route('teacher.analytics.export', array_merge(request()->query(), ['format' => 'csv']))); ?>"
            class="aiq-button aiq-button-primary rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            Export CSV
        </a>
        <a
            href="<?php echo e(route('teacher.analytics.export', array_merge(request()->query(), ['format' => 'pdf']))); ?>"
            target="_blank"
            class="aiq-button aiq-button-secondary rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Export PDF
        </a>


        <?php endif; ?>

    </nav>

    <form method="GET" action="<?php echo e(route('teacher.analytics.index')); ?>" class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-600">Analytics scope</p>
            <p class="mt-1 text-xs text-slate-500">Apply one class selection to the chart, totals, and student performance ranking.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <label class="text-xs font-semibold text-slate-600">
                Show
                <select name="scope" x-model="selectedScope" class="mt-1 block w-full min-w-52 rounded-xl border-slate-200 bg-white px-3 py-2.5 text-sm aiq-field">
                    <option value="all">All your classes</option>
                    <?php if($teacherDepartments->isNotEmpty()): ?>
                        <option value="department">Classes in assigned departments</option>
                    <?php endif; ?>
                    <option value="class">One class</option>
                </select>
            </label>
            <label x-cloak x-show="selectedScope === 'class'" class="text-xs font-semibold text-slate-600">
                Class
                <select name="class_id" :disabled="selectedScope !== 'class'" :required="selectedScope === 'class'" class="mt-1 block w-full min-w-52 rounded-xl border-slate-200 bg-white px-3 py-2.5 text-sm aiq-field">
                    <option value="">Choose a class</option>
                    <?php $__currentLoopData = $availableClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($class->id); ?>" <?php if($selectedClassId === $class->id): echo 'selected'; endif; ?>><?php echo e($class->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <button type="submit" class="aiq-button aiq-button-primary rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Apply</button>
        </div>
    </form>



    
    
    

    <div
        x-show="section === 'performance'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="space-y-10">


        
        
        

        <section>

            <div class="mb-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Name</p>
                    <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e(trim(auth()->user()->fname.' '.auth()->user()->lname) ?: auth()->user()->name); ?></p>
                </div>
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">ID</p>
                    <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e(auth()->user()->role === 'teacher' ? (auth()->user()->teacher_id ?? '—') : (auth()->user()->role === 'student' ? (auth()->user()->student_id ?? '—') : '—')); ?></p>
                </div>
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Department</p>
                    <p class="mt-1 text-sm font-bold text-slate-800"><?php echo e(auth()->user()->role === 'admin' ? 'ADMIN' : ($teacherDepartments->pluck('name')->join(', ') ?: '—')); ?></p>
                </div>
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Role</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">Teacher</p>
                </div>
            </div>

            <div class="mb-6">

                <p
                    class="text-[10px] font-extrabold uppercase
                           tracking-[0.2em] text-slate-400">
                    Academic Pulse
                </p>
                <p class="mt-1 text-xs font-semibold text-slate-500">Viewing: <?php echo e($scopeLabel); ?></p>

                <h2
                    class="mt-1 text-lg font-extrabold
                           tracking-tight text-slate-950">
                    Overall examination performance
                </h2>

            </div>


            <div
                class="analytics-metric-grid grid grid-cols-2 gap-x-6 gap-y-7
                       border-y border-slate-200 py-7
                       lg:grid-cols-4">


                
                <div class="border-r border-slate-200 pr-5">

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Average
                    </p>

                    <p
                        class="mt-2 text-4xl font-black
                               tracking-[-0.06em] text-slate-950">
                        <?php echo e(number_format($averageScore, 1)); ?>

                        <span class="text-lg text-slate-300">%</span>
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Overall score
                    </p>

                </div>



                
                <div class="border-r border-slate-200 pr-5">

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Highest
                    </p>

                    <p
                        class="mt-2 text-4xl font-black
                               tracking-[-0.06em] text-slate-950">
                        <?php echo e(number_format($highestScore, 1)); ?>

                        <span class="text-lg text-slate-300">%</span>
                    </p>

                    <p class="mt-1 text-xs text-emerald-600">
                        Best recorded performance
                    </p>

                </div>



                
                <div class="border-r border-slate-200 pr-5">

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Lowest
                    </p>

                    <p
                        class="mt-2 text-4xl font-black
                               tracking-[-0.06em] text-slate-950">
                        <?php echo e(number_format($lowestScore, 1)); ?>

                        <span class="text-lg text-slate-300">%</span>
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Lowest recorded performance
                    </p>

                </div>



                
                <div>

                    <p
                        class="text-[9px] font-extrabold uppercase
                               tracking-[0.18em] text-slate-400">
                        Pass Rate
                    </p>

                    <p
                        class="mt-2 text-4xl font-black
                               tracking-[-0.06em] text-indigo-600">
                        <?php echo e(number_format($passRate, 1)); ?>

                        <span class="text-lg text-indigo-300">%</span>
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Completed attempts
                    </p>

                </div>

            </div>

        </section>



        
        
        
        <section class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-8">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-600">Examination Comparison</p>
                        <h3 class="mt-1 text-lg font-extrabold text-slate-950">Average, highest, and lowest by exam</h3>
                    </div>
                    <select x-model="chartType" class="rounded-lg border-slate-300 text-xs font-bold aiq-field">
                        <option value="bar">Bar chart</option>
                        <option value="line">Line chart</option>
                        <option value="radar">Radar chart</option>
                        <option value="doughnut">Doughnut chart</option>
                        <option value="pie">Pie chart</option>
                    </select>
                </div>
                <div class="mt-5 h-80">
                    <canvas id="teacherExamChart"
                        data-labels='<?php echo json_encode($examChartLabels, 15, 512) ?>' 
                        data-average='<?php echo json_encode($examChartAverage, 15, 512) ?>' 
                        data-highest='<?php echo json_encode($examChartHighest, 15, 512) ?>' 
                        data-lowest='<?php echo json_encode($examChartLowest, 15, 512) ?>' 
                        data-overall-average="<?php echo e($averageScore); ?>"
                        data-overall-highest="<?php echo e($highestScore); ?>"
                        data-overall-lowest="<?php echo e($lowestScore); ?>"></canvas>
                    <div id="teacherExamChartEmpty" class="hidden h-full items-center justify-center rounded-xl border border-dashed border-slate-300 text-center text-sm font-semibold text-slate-500">
                        No examination performance data yet.
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-4">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-indigo-600">Pass / Fail Distribution</p>
                <h3 class="mt-1 text-lg font-extrabold text-slate-950">Attempt outcomes</h3>
                <div class="mt-5 h-80"><canvas id="teacherOutcomeChart" data-passed="<?php echo e($passed); ?>" data-failed="<?php echo e($failed); ?>"></canvas></div>
            </div>
        </section>


        
        
        

        <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">


            
            <div
                class="border border-slate-200 bg-white
                       p-6 lg:col-span-7 aiq-panel aiq-panel-interactive">

                <div class="flex items-start justify-between">

                    <div>

                        <p
                            class="text-[10px] font-extrabold uppercase
                                   tracking-[0.2em] text-indigo-600">
                            Performance Level
                        </p>

                        <h3
                            class="mt-2 text-lg font-extrabold
                                   text-slate-950">
                            Overall score position
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Average performance across completed examination attempts.
                        </p>

                    </div>

                </div>


                <div class="mt-10">

                    <div class="flex items-end justify-between">

                        <div>

                            <p
                                class="text-5xl font-black
                                       tracking-[-0.07em]
                                       text-slate-950">
                                <?php echo e(number_format($averageScore, 1)); ?>

                                <span class="text-xl text-slate-300">%</span>
                            </p>

                            <p
                                class="mt-2 text-xs font-semibold
                                       text-slate-400">
                                Overall average
                            </p>

                        </div>


                        <div class="text-right">

                            <p
                                class="text-[9px] font-extrabold uppercase
                                       tracking-[0.16em] text-slate-400">
                                Pass Rate
                            </p>

                            <p
                                class="mt-1 text-xl font-black
                                       text-indigo-600">
                                <?php echo e(number_format($passRate, 1)); ?>%
                            </p>

                        </div>

                    </div>



                    
                    <div class="mt-8">

                        <div class="mb-2 flex items-center justify-between">

                            <span
                                class="text-[9px] font-extrabold uppercase
                                       tracking-wider text-slate-400">
                                Average
                            </span>

                            <span class="text-xs font-black text-slate-700">
                                <?php echo e(number_format($averageScore, 1)); ?>%
                            </span>

                        </div>

                        <div class="h-2 overflow-hidden bg-slate-100">

                            <div
                                class="h-full bg-indigo-600
                                       transition-all duration-1000"
                                style="width: <?php echo e($safeAverage); ?>%">
                            </div>

                        </div>

                    </div>



                    
                    <div class="mt-6">

                        <div class="mb-2 flex items-center justify-between">

                            <span
                                class="text-[9px] font-extrabold uppercase
                                       tracking-wider text-slate-400">
                                Pass Rate
                            </span>

                            <span class="text-xs font-black text-slate-700">
                                <?php echo e(number_format($passRate, 1)); ?>%
                            </span>

                        </div>

                        <div class="h-2 overflow-hidden bg-slate-100">

                            <div
                                class="h-full bg-emerald-500
                                       transition-all duration-1000"
                                style="width: <?php echo e($safePassRate); ?>%">
                            </div>

                        </div>

                    </div>



                    <div
                        class="mt-3 flex justify-between
                               text-[9px] font-bold text-slate-300">
                        <span>0</span>
                        <span>25</span>
                        <span>50</span>
                        <span>75</span>
                        <span>100</span>
                    </div>

                </div>

            </div>



            
            <div
                class="bg-slate-950 p-6 text-white
                       lg:col-span-5">

                <p
                    class="text-[10px] font-extrabold uppercase
                           tracking-[0.2em] text-indigo-400">
                    Outcome Breakdown
                </p>

                <h3 class="mt-2 text-lg font-extrabold">
                    Completed attempts
                </h3>

                <p class="mt-1 text-sm text-slate-400">
                    Pass and fail distribution across examinations.
                </p>



                <div class="mt-8 grid grid-cols-2 gap-4">

                    <div class="border-r border-slate-800">

                        <p
                            class="text-[9px] font-extrabold uppercase
                                   tracking-[0.16em] text-slate-500">
                            Passed
                        </p>

                        <p
                            class="mt-2 text-4xl font-black
                                   tracking-[-0.05em]
                                   text-emerald-400">
                            <?php echo e($passed); ?>

                        </p>

                    </div>


                    <div class="pl-2">

                        <p
                            class="text-[9px] font-extrabold uppercase
                                   tracking-[0.16em] text-slate-500">
                            Failed
                        </p>

                        <p
                            class="mt-2 text-4xl font-black
                                   tracking-[-0.05em]
                                   text-rose-400">
                            <?php echo e($failed); ?>

                        </p>

                    </div>

                </div>



                <div class="mt-8 border-t border-slate-800 pt-5">

                    <div class="flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Total completed attempts
                        </span>

                        <span class="text-sm font-black text-white">
                            <?php echo e($totalAttempts); ?>

                        </span>

                    </div>


                    <div class="mt-4 flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Students represented
                        </span>

                        <span class="text-sm font-black text-white">
                            <?php echo e($totalStudents); ?>

                        </span>

                    </div>

                </div>

            </div>

        </section>



        
        
        

        <section>

            <div class="mb-5 flex items-end justify-between">

                <div>

                    <p
                        class="text-[10px] font-extrabold uppercase
                               tracking-[0.2em] text-slate-400">
                        Performance Movement
                    </p>

                    <h3
                        class="mt-1 text-lg font-extrabold
                               text-slate-950">
                        Student changes
                    </h3>

                </div>


                <button
                    type="button"
                    @click="section = 'students'"
                    class="group text-xs font-bold
                           text-indigo-600 transition-all
                           hover:text-indigo-700 active:scale-95 aiq-button aiq-button-secondary">

                    View students

                    <span
                        class="inline-block transition-transform
                               group-hover:translate-x-1">
                        →
                    </span>

                </button>

            </div>


            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">


                
                <div class="border-t-2 border-emerald-500 bg-white aiq-panel aiq-panel-interactive">

                    <div
                        class="flex items-center justify-between
                               border-b border-slate-200 px-5 py-4">

                        <div>

                            <p
                                class="text-[9px] font-extrabold uppercase
                                       tracking-[0.16em] text-emerald-600">
                                Improving
                            </p>

                            <p class="mt-1 text-sm font-bold text-slate-800">
                                Positive score movement
                            </p>

                        </div>

                        <span
                            class="text-2xl font-black
                                   text-emerald-600">
                            <?php echo e($improvingCount); ?>

                        </span>

                    </div>


                    <div class="divide-y divide-slate-100">

                        <?php $__empty_1 = true; $__currentLoopData = $improvingStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $analytics): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <div
                            class="group flex items-center
                                       justify-between px-5 py-4
                                       transition-colors hover:bg-emerald-50/40">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-8 w-8 items-center
                                               justify-center rounded-full
                                               bg-slate-100 text-[9px]
                                               font-black text-slate-500
                                               transition-colors
                                               group-hover:bg-emerald-100
                                               group-hover:text-emerald-700">

                                    <?php echo e(strtoupper(substr($analytics->student->fname, 0, 1))); ?>

                                    <?php echo e(strtoupper(substr($analytics->student->lname, 0, 1))); ?>


                                </div>


                                <span
                                    class="text-xs font-bold
                                               text-slate-700">
                                    <?php echo e($analytics->student->fname); ?>

                                    <?php echo e($analytics->student->lname); ?>

                                </span>

                            </div>


                            <span
                                class="text-xs font-black
                                           text-emerald-600">
                                ↑ <?php echo e(number_format(abs($analytics->improvement_rate), 1)); ?>%
                            </span>

                        </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="px-5 py-10 text-center">

                            <p class="text-xs text-slate-400">
                                No improving students yet.
                            </p>

                        </div>

                        <?php endif; ?>

                    </div>

                </div>



                
                <div class="border-t-2 border-rose-500 bg-white aiq-panel aiq-panel-interactive">

                    <div
                        class="flex items-center justify-between
                               border-b border-slate-200 px-5 py-4">

                        <div>

                            <p
                                class="text-[9px] font-extrabold uppercase
                                       tracking-[0.16em] text-rose-600">
                                Declining
                            </p>

                            <p class="mt-1 text-sm font-bold text-slate-800">
                                Negative score movement
                            </p>

                        </div>

                        <span
                            class="text-2xl font-black
                                   text-rose-600">
                            <?php echo e($decliningCount); ?>

                        </span>

                    </div>


                    <div class="divide-y divide-slate-100">

                        <?php $__empty_1 = true; $__currentLoopData = $decliningStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $analytics): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <div
                            class="group flex items-center
                                       justify-between px-5 py-4
                                       transition-colors hover:bg-rose-50/40">

                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-8 w-8 items-center
                                               justify-center rounded-full
                                               bg-slate-100 text-[9px]
                                               font-black text-slate-500
                                               transition-colors
                                               group-hover:bg-rose-100
                                               group-hover:text-rose-700">

                                    <?php echo e(strtoupper(substr($analytics->student->fname, 0, 1))); ?>

                                    <?php echo e(strtoupper(substr($analytics->student->lname, 0, 1))); ?>


                                </div>


                                <span
                                    class="text-xs font-bold
                                               text-slate-700">
                                    <?php echo e($analytics->student->fname); ?>

                                    <?php echo e($analytics->student->lname); ?>

                                </span>

                            </div>


                            <span
                                class="text-xs font-black
                                           text-rose-600">
                                ↓ <?php echo e(number_format(abs($analytics->improvement_rate), 1)); ?>%
                            </span>

                        </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="px-5 py-10 text-center">

                            <p class="text-xs text-slate-400">
                                No declining students yet.
                            </p>

                        </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

    </div>



    
    
    

    <div
        x-cloak
        x-show="section === 'students'"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0">


        <section>

            <div
                class="mb-6 flex flex-col gap-4
                       lg:flex-row lg:items-end
                       lg:justify-between">

                <div>

                    <p
                        class="text-[10px] font-extrabold uppercase
                               tracking-[0.2em] text-indigo-600">
                        Student Performance
                    </p>

                    <h2
                        class="mt-1 text-xl font-extrabold
                               tracking-tight text-slate-950">
                        Performance ranking
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Students ordered by their average examination score.
                    </p>

                </div>



                
                <div class="relative w-full lg:w-80">

                    <svg
                        class="absolute left-3.5 top-1/2
                               h-4 w-4 -translate-y-1/2
                               text-slate-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z" />

                    </svg>


                    <input
                        type="text"
                        x-model="studentSearch"
                        placeholder="Search student..."
                        class="w-full rounded-xl border
                               border-slate-200 bg-white
                               py-2.5 pl-10 pr-4
                               text-sm font-medium text-slate-700
                               outline-none transition-all
                               placeholder:text-slate-400
                               focus:border-indigo-400
                               focus:ring-4
                               focus:ring-indigo-100/60 aiq-field">

                </div>

                <label class="w-full text-xs font-semibold text-slate-600 lg:w-48">
                    Performance filter
                    <select x-model="studentFilter" class="mt-1 w-full rounded-xl border-slate-200 bg-white px-3 py-2.5 text-sm aiq-field">
                        <option value="all">All students</option>
                        <option value="passing">Passing average (75%+)</option>
                        <option value="support">Needs support (under 75%)</option>
                    </select>
                </label>

            </div>



            
            <div class="analytics-table overflow-hidden border border-slate-200 bg-white aiq-panel">

                <div class="overflow-x-auto">

                    <table class="w-full border-collapse text-left">

                        <thead>

                            <tr
                                class="border-b border-slate-200
                                       bg-slate-50 text-[9px]
                                       font-extrabold uppercase
                                       tracking-[0.16em]
                                       text-slate-400">

                                <th class="px-5 py-3.5">
                                    Rank
                                </th>

                                <th class="px-5 py-3.5">
                                    Student
                                </th>

                                <th class="px-5 py-3.5">
                                    Exams
                                </th>

                                <th class="px-5 py-3.5">
                                    Average
                                </th>

                                <th class="px-5 py-3.5">
                                    Recent score trend
                                </th>

                                <th class="px-5 py-3.5">
                                    Performance
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $__empty_1 = true; $__currentLoopData = $studentRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $studentName = $student['student']->fname.' '.$student['student']->lname;
                                    $studentAverage = (float) $student['average'];
                                    $safeStudentAverage = max(0, min(100, $studentAverage));
                                    $isPassingAverage = $studentAverage >= 75;
                                ?>

                                <tr
                                    x-show="(studentSearch === '' || <?php echo \Illuminate\Support\Js::from(strtolower($studentName))->toHtml() ?>.includes(studentSearch.toLowerCase())) && (studentFilter === 'all' || (studentFilter === 'passing' && <?php echo \Illuminate\Support\Js::from($isPassingAverage)->toHtml() ?>) || (studentFilter === 'support' && <?php echo \Illuminate\Support\Js::from(!$isPassingAverage)->toHtml() ?>))"
                                    x-transition.opacity
                                    class="group border-b border-slate-100 transition-colors last:border-0 hover:bg-indigo-50/30">
                                    <td class="px-5 py-4">
                                        <span class="text-sm font-black <?php echo e($loop->iteration <= 3 ? 'text-indigo-600' : 'text-slate-400'); ?>">
                                            #<?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?>

                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[9px] font-black text-slate-600 transition-colors group-hover:bg-indigo-100 group-hover:text-indigo-700">
                                                <?php echo e(strtoupper(substr($student['student']->fname, 0, 1))); ?>

                                                <?php echo e(strtoupper(substr($student['student']->lname, 0, 1))); ?>

                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-800"><?php echo e($studentName); ?></p>
                                                <p class="mt-0.5 text-[9px] font-semibold uppercase tracking-wider text-slate-400">Student</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-xs font-semibold text-slate-500"><?php echo e($student['attempts']); ?></td>
                                    <td class="px-5 py-4">
                                        <span class="text-sm font-black text-slate-950"><?php echo e(number_format($studentAverage, 1)); ?>%</span>
                                    </td>
                                    <td class="min-w-[150px] px-5 py-4">
                                        <div class="flex h-12 items-end gap-1" role="img" aria-label="Recent exam score chart for <?php echo e($studentName); ?>">
                                            <?php $__currentLoopData = array_slice($student['score_history'], -8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scorePoint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $scorePercentage = max(6, min(100, (float) $scorePoint['percentage']));
                                                ?>
                                                <span
                                                    class="min-w-2 flex-1 rounded-t-sm <?php echo e($scorePoint['percentage'] >= 75 ? 'bg-emerald-500' : 'bg-indigo-500'); ?>"
                                                    style="height: <?php echo e($scorePercentage); ?>%"
                                                    title="<?php echo e($scorePoint['exam']); ?>: <?php echo e(number_format($scorePoint['percentage'], 1)); ?>%">
                                                </span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                        <p class="mt-1 text-[9px] text-slate-400">Latest <?php echo e(min(8, count($student['score_history']))); ?> of <?php echo e($student['attempts']); ?> exams</p>
                                    </td>
                                    <td class="min-w-[180px] px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-1.5 flex-1 overflow-hidden bg-slate-100">
                                                <div class="h-full bg-indigo-600 transition-all duration-700" style="width: <?php echo e($safeStudentAverage); ?>%"></div>
                                            </div>
                                            <?php if($isPassingAverage): ?>
                                                <span class="text-[9px] font-extrabold uppercase tracking-wider text-emerald-600">Passing</span>
                                            <?php else: ?>
                                                <span class="text-[9px] font-extrabold uppercase tracking-wider text-rose-500">Below 75%</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <p class="text-sm font-bold text-slate-600">No completed examinations yet.</p>
                                        <p class="mt-1 text-xs text-slate-400">Student analytics will appear after examination attempts are completed.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </div>

</div>


<?php $__env->startPush('scripts'); ?>
<script>
(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('.analytics-metric-grid > div').forEach(card => {
        card.addEventListener('pointermove', event => {
            if (event.pointerType === 'touch') return;
            const r = card.getBoundingClientRect();
            card.style.setProperty('--tilt-x', `${(0.5-(event.clientY-r.top)/r.height)*4}deg`);
            card.style.setProperty('--tilt-y', `${((event.clientX-r.left)/r.width-0.5)*6}deg`);
        });
        card.addEventListener('pointerleave', () => { card.style.setProperty('--tilt-x','0deg'); card.style.setProperty('--tilt-y','0deg'); });
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/teacher/analytics/index.blade.php ENDPATH**/ ?>