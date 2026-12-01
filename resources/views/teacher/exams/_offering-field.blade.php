@php
    $selectedOffering = old(
        'class_subject_id',
        $exam->class_subject_id ?? request()->query('offering')
    );
@endphp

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

        @foreach ($offerings as $offering)
            <option
                value="{{ $offering->id }}"
                @selected((string) $selectedOffering === (string) $offering->id)
            >
                {{ $offering->schoolClass?->name }} —
                {{ $offering->subject?->name }} —
                EDP {{ $offering->edp_code }}
                @if ($offering->academic_term)
                    ({{ $offering->academic_term }})
                @endif
            </option>
        @endforeach
    </select>

    @if ($offerings->isEmpty())
        <p class="text-sm text-slate-600">
            You have no assigned subject offerings yet.
        </p>
    @endif

    @error('class_subject_id')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>