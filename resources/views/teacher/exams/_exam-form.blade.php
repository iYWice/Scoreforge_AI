@php
    $editing = $exam !== null;
    $selectedOffering = old('class_subject_id', $exam?->class_subject_id);
    $totalItems = old('total_items', $exam?->total_items ?? ($inPanel ? '' : 1));

    $passingScore = $inPanel
        ? old('passing_score', '')
        : (is_numeric($totalItems) ? (int) ceil((int) $totalItems * 0.75) : '');

    $randomize = session()->hasOldInput('title')
        ? old('randomize_questions', false)
        : ($exam?->randomize_questions ?? true);

    $fieldClass = 'aiq-field mt-1 block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800';
    $labelClass = 'block text-sm font-semibold text-slate-700';
@endphp

<form
    id="examForm"
    method="POST"
    action="{{ $editing ? route('teacher.exams.update', $exam->id) : route('teacher.exams.store') }}"
    class="space-y-5"
>
    @csrf

    @if ($editing)
        @method('PUT')
    @endif

    <div
        id="examFormErrors"
        role="alert"
        aria-live="polite"
        class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        @if (!$errors->any()) hidden @endif
    >
        @if ($errors->any())
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    <div>
        <label for="exam_title" class="{{ $labelClass }}">Exam title</label>
        <input
            id="exam_title"
            name="title"
            type="text"
            value="{{ old('title', $exam?->title) }}"
            placeholder="e.g. Database Systems Midterm"
            class="{{ $fieldClass }}"
            required
        >
    </div>

    <div>
        <label for="class_subject_id" class="{{ $labelClass }}">
            Subject offering
        </label>

        <select
            id="class_subject_id"
            name="class_subject_id"
            class="{{ $fieldClass }}"
            required
        >
            <option value="">Select a subject offering</option>

            @foreach ($offerings as $offering)
                <option
                    value="{{ $offering->id }}"
                    @selected((string) $selectedOffering === (string) $offering->id)
                >
                    {{ $offering->subject?->name ?? 'Unnamed subject' }}
                    — {{ $offering->schoolClass?->name ?? 'Unnamed section' }}
                    — EDP {{ $offering->edp_code }}
                    @if (filled($offering->academic_term))
                        ({{ $offering->academic_term }})
                    @endif
                </option>
            @endforeach
        </select>

        @if ($offerings->isEmpty())
            <p class="mt-2 text-sm text-amber-700">
                You have no assigned subject offerings. Ask your administrator
                to assign an offering before saving an exam.
            </p>
        @elseif ($editing && ! $selectedOffering)
            <p class="mt-2 text-sm text-amber-700">
                This exam has no saved offering. Select the correct EDP code before saving.
            </p>
        @endif
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label for="total_items" class="{{ $labelClass }}">Total items</label>
            <input
                id="total_items"
                name="total_items"
                type="number"
                min="1"
                value="{{ $totalItems }}"
                placeholder="20"
                class="{{ $fieldClass }}"
                required
            >
        </div>

        <div>
            <label for="duration" class="{{ $labelClass }}">Duration (minutes)</label>
            <input
                id="duration"
                name="duration"
                type="number"
                min="1"
                value="{{ old('duration', $exam?->duration) }}"
                placeholder="60"
                class="{{ $fieldClass }}"
                required
            >
        </div>

        <div>
            <label for="passing_score" class="{{ $labelClass }}">Passing score</label>
            <input
                id="passing_score"
                name="passing_score"
                type="number"
                min="0"
                value="{{ $passingScore }}"
                placeholder="15"
                class="{{ $fieldClass }}"
                @if (!$inPanel) readonly @endif
                required
            >
        </div>
    </div>

    @if ($editing || $inPanel)
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="opens_at" class="{{ $labelClass }}">Opens at (optional)</label>
                <input
                    id="opens_at"
                    name="opens_at"
                    type="datetime-local"
                    value="{{ old('opens_at', $exam?->opens_at?->format('Y-m-d\TH:i')) }}"
                    class="{{ $fieldClass }}"
                >
            </div>

            <div>
                <label for="closes_at" class="{{ $labelClass }}">Deadline (optional)</label>
                <input
                    id="closes_at"
                    name="closes_at"
                    type="datetime-local"
                    value="{{ old('closes_at', $exam?->closes_at?->format('Y-m-d\TH:i')) }}"
                    class="{{ $fieldClass }}"
                >
            </div>
        </div>
    @endif

    <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
        <input
            type="checkbox"
            name="randomize_questions"
            value="1"
            @checked($randomize)
            class="aiq-check h-4 w-4"
        >
        <span class="text-sm font-semibold text-slate-700">
            Randomize question order
        </span>
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <button
            id="saveExamButton"
            type="submit"
            class="aiq-button aiq-button-primary rounded-xl bg-indigo-700 px-5 py-3 text-sm font-bold text-white disabled:opacity-50"
            @disabled($offerings->isEmpty())
        >
            {{ $editing ? 'Save Changes' : 'Create Examination' }}
        </button>

        @if ($inPanel)
            <button
                type="button"
                onclick="closeCreateExam()"
                class="aiq-button aiq-button-secondary rounded-xl border px-5 py-3 text-sm font-semibold"
            >
                Cancel
            </button>
        @else
            <a
                href="{{ route('teacher.exams.index') }}"
                class="aiq-button aiq-button-secondary rounded-xl border px-5 py-3 text-sm font-semibold"
            >
                Cancel
            </a>
        @endif
    </div>
</form>

@if (!$inPanel)
    <script>
        (() => {
            const items = document.getElementById('total_items');
            const score = document.getElementById('passing_score');

            function updatePassingScore() {
                const total = items.valueAsNumber;
                score.value = Number.isInteger(total) && total > 0
                    ? Math.ceil(total * 0.75)
                    : '';
            }

            items.addEventListener('input', updatePassingScore);
            updatePassingScore();
        })();
    </script>
@endif