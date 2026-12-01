@extends('layouts.app')

@section('title', $section->name . ' Offerings | AI-Q')
@section('page-title', 'Subject Offerings')

@section('content')
<div class="mx-auto max-w-6xl space-y-5">

    <a href="{{ route('admin.department-directory.sections', $department->id) }}"
       class="text-sm font-semibold text-indigo-700 underline">
        &larr; {{ $department->name }} sections
    </a>

    <header class="aiq-panel rounded-2xl p-5">
        <h1 class="text-2xl font-bold text-slate-900">
            {{ $section->name }} — Subject offerings
        </h1>
        <p class="mt-1 text-sm text-slate-600">{{ $department->name }}</p>
    </header>

    @if(session('success'))
        <p role="status" class="aiq-alert aiq-alert-success rounded-xl p-4">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <ul role="alert" class="list-inside list-disc rounded-xl bg-rose-50 p-4 text-sm text-rose-800">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if(!$department->is_active)
        <p class="aiq-panel rounded-xl p-4">
            This department is inactive. Its saved offerings are listed below.
        </p>
    @elseif($teachers->isEmpty())
        <p class="aiq-panel rounded-xl p-4">
            <a class="font-semibold text-indigo-700 underline"
               href="{{ route('admin.department-directory.teachers', $department->id) }}">
                Assign a teacher to this department
            </a>
            before creating an offering.
        </p>
    @else
        <form method="POST"
              action="{{ route('admin.department-directory.offerings.store', [
                  'departmentId' => $department->id,
                  'sectionId' => $section->id,
              ]) }}"
              class="aiq-panel grid gap-4 rounded-2xl p-5 sm:grid-cols-2">
            @csrf

            <h2 class="text-lg font-bold sm:col-span-2">Add subject offering</h2>

            <label class="block text-sm font-semibold">
                Academic term
                <input name="academic_term" required maxlength="80"
                       value="{{ old('academic_term') }}"
                       placeholder="e.g. 2026–2027, First Semester"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <label class="block text-sm font-semibold">
                Subject
                <input name="subject_name" required maxlength="255"
                       value="{{ old('subject_name') }}"
                       placeholder="e.g. IT-ELEC 3"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <label class="block text-sm font-semibold">
                EDP code
                <input type="text" name="edp_code" required inputmode="numeric"
                       minlength="5" maxlength="6" pattern="[0-9]{5,6}"
                       value="{{ old('edp_code') }}" placeholder="07088"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <label class="block text-sm font-semibold">
                Units
                <input type="number" name="units" required
                       min="0.1" max="999.9" step="0.1"
                       value="{{ old('units') }}"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <label class="block text-sm font-semibold">
                Assigned teacher
                <select name="teacher_id" required class="aiq-field mt-1 block w-full rounded-xl">
                    <option value="">Select a teacher</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            @selected((string) old('teacher_id') === (string) $teacher->id)>
                            {{ trim($teacher->fname . ' ' . $teacher->lname) ?: $teacher->email }}
                            — {{ $teacher->email }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-semibold">
                Room
                <input name="room" required maxlength="80"
                       value="{{ old('room') }}" placeholder="e.g. M1"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <fieldset class="sm:col-span-2">
                <legend class="text-sm font-semibold">Meeting days</legend>
                <div class="mt-2 flex flex-wrap gap-4">
                    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                        <label class="flex items-center gap-1 text-sm">
                            <input type="checkbox" name="days[]" value="{{ $day }}"
                                   @checked(in_array($day, (array) old('days', []), true))>
                            {{ $day }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="block text-sm font-semibold">
                Start time
                <input type="time" name="start_time" required
                       value="{{ old('start_time') }}"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <label class="block text-sm font-semibold">
                End time
                <input type="time" name="end_time" required
                       value="{{ old('end_time') }}"
                       class="aiq-field mt-1 block w-full rounded-xl">
            </label>

            <div class="sm:col-span-2">
                <button class="aiq-button aiq-button-primary rounded-xl px-4 py-2">
                    Save offering
                </button>
            </div>
        </form>
    @endif

    <section class="aiq-panel overflow-x-auto rounded-2xl p-5">
        <h2 class="mb-4 text-lg font-bold">
            Section schedule ({{ $offerings->count() }})
        </h2>

        <table class="min-w-full text-left text-sm">
            <thead>
                <tr class="border-b text-slate-600">
                    @foreach(['EDP code', 'Subject', 'Units', 'Schedule / room', 'Teacher', 'Term'] as $heading)
                        <th scope="col" class="px-3 py-2">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($offerings as $offering)
                    <tr class="border-b">
                        <td class="whitespace-nowrap px-3 py-3 font-semibold">{{ $offering->edp_code }}</td>
                        <td class="px-3 py-3">{{ $offering->subject_name ?? 'Subject unavailable' }}</td>
                        <td class="px-3 py-3">{{ $offering->units ?? '—' }}</td>
                        <td class="px-3 py-3">{{ $offering->schedule }}</td>
                        <td class="px-3 py-3">
                            {{ trim($offering->fname . ' ' . $offering->lname)
                                ?: ($offering->teacher_email ?? 'Teacher unavailable') }}
                        </td>
                        <td class="px-3 py-3">{{ $offering->academic_term ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-5 text-slate-600">
                            No subject offerings for this section yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection