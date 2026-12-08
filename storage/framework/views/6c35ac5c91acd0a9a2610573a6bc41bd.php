<?php ($helpRole = auth()->user()->role); ?>

<?php if(in_array($helpRole, ['teacher', 'student'], true)): ?>
    <div x-data="{ helpOpen: false }" @keydown.escape.window="helpOpen = false">
        <button
            type="button"
            @click="helpOpen = !helpOpen"
            :aria-expanded="helpOpen.toString()"
            aria-controls="role-help-panel"
            aria-label="Open help and instructions"
            class="fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full border-2 border-slate-950 bg-indigo-600 text-2xl font-black text-white shadow-lg transition hover:-translate-y-1 hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-300">
            ?
        </button>

        <div
            x-show="helpOpen"
            x-transition.opacity
            x-cloak
            @click.self="helpOpen = false"
            class="fixed inset-0 z-40 bg-slate-950/40"
            aria-hidden="true"></div>

        <aside
            id="role-help-panel"
            x-show="helpOpen"
            x-transition:enter="transform transition ease-out duration-200"
            x-transition:enter-start="translate-y-4 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transform transition ease-in duration-150"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-4 opacity-0"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="role-help-title"
            class="fixed bottom-24 right-4 z-50 flex max-h-[75vh] w-[calc(100vw-2rem)] max-w-md flex-col overflow-y-auto rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl sm:bottom-24 sm:right-6 sm:p-7">
            <header class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-indigo-600">Quick help</p>
                    <h2 id="role-help-title" class="mt-1 text-xl font-extrabold text-slate-950">
                        <?php echo e($helpRole === 'teacher' ? 'Teacher quick guide' : 'Student quick guide'); ?>

                    </h2>
                </div>
                <button
                    type="button"
                    @click="helpOpen = false"
                    aria-label="Close help and instructions"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50">✕</button>
            </header>

            <?php if($helpRole === 'teacher'): ?>
                <ol class="mt-5 space-y-4">
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">1</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Check your assignments</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Use Classes and Subjects to review the classes, subjects, and schedules assigned to you. Ask an administrator to change an assignment.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">2</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Prepare an exam</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Open Exams to create an assessment, add questions, check its settings, and publish it for students.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">3</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Manage the subject roster</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">In Subjects, select students who belong to the assigned class and save. Unchecked students are removed from that subject.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">4</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Review student progress</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Use Analytics to review class and exam results and identify students who may need support.</p>
                        </div>
                    </li>
                </ol>
            <?php else: ?>
                <ol class="mt-5 space-y-4">
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">1</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Join your class</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Open Classes, choose Join Class, and enter the code provided by your teacher.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">2</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Open a class and its exam</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Choose a joined class, review its subjects, and open an available examination.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">3</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Read instructions before starting</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Check the time limit and exam rules, then begin when you are ready.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-extrabold text-indigo-700">4</span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Answer and submit</h3>
                            <p class="mt-1 text-sm leading-5 text-slate-600">Complete the questions and submit before the timer ends. Check History and Feedback afterward for results and comments.</p>
                        </div>
                    </li>
                </ol>
            <?php endif; ?>

            <p class="mt-5 rounded-xl bg-indigo-50 p-3 text-xs leading-5 text-indigo-900">
                You can reopen this guide anytime by clicking the <strong>?</strong> button in the bottom-right corner.
            </p>
        </aside>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\User\Desktop\Scoreforge_AI\resources\views/layouts/role-help.blade.php ENDPATH**/ ?>