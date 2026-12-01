@extends('layouts.app')

@section('title', $department->code . ' Sections | AI-Q')
@section('page-title', 'Department Sections')

@section('content')
<div class="mx-auto max-w-5xl space-y-5">

    <a href="{{ route('admin.department-directory.index') }}"
       class="text-sm font-semibold text-indigo-700 underline">
        &larr; All departments
    </a>

    <header class="aiq-panel rounded-2xl p-5 sm:p-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            {{ $department->code }}
            &middot;
            {{ $department->is_active ? 'Active' : 'Inactive' }}
        </p>

        <h1 class="mt-1 text-2xl font-bold text-slate-900">
            {{ $department->name }}
        </h1>
    </header>

    @if(session('success'))
        <p role="status"
           class="aiq-alert aiq-alert-success rounded-xl bg-emerald-50
                  px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </p>
    @endif

    @error('class_id')
        <p role="alert" class="rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ $message }}
        </p>
    @enderror

    @if($department->is_active && $availableSections->isNotEmpty())
        <form method="POST"
              action="{{ route('admin.department-directory.sections.assign', $department->id) }}"
              class="aiq-panel rounded-2xl p-5 sm:p-6">
            @csrf

            <label for="class_id" class="block text-sm font-semibold text-slate-800">
                Assign an existing section
            </label>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <select id="class_id"
                        name="class_id"
                        required
                        class="aiq-field min-w-0 flex-1 rounded-xl border-slate-300 bg-white">
                    <option value="">Select an unassigned section</option>

                    @foreach($availableSections as $section)
                        <option value="{{ $section->id }}"
                                @selected((string) old('class_id') === (string) $section->id)>
                            {{ $section->name }}
                            — {{ $section->class_code ?: 'ID ' . $section->id }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="aiq-button aiq-button-primary rounded-xl
                               bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                    Assign section
                </button>
            </div>
        </form>
    @elseif(! $department->is_active)
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            This department is inactive. Its assigned sections are listed below.
        </p>
    @else
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            No unassigned sections are available.
        </p>
    @endif

    <section class="aiq-panel overflow-hidden rounded-2xl bg-white">
        <h2 class="px-5 py-4 text-lg font-bold text-slate-900">
            Assigned sections ({{ $assignedSections->count() }})
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-5 py-3">Section</th>
                        <th scope="col" class="px-5 py-3">Class code</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($assignedSections as $section)
                        <tr>
                            <td class="px-5 py-3">
    <div class="font-semibold text-slate-900">
        {{ $section->name }}
    </div>

    <a href="{{ route('admin.department-directory.offerings', [
            'departmentId' => $department->id,
            'sectionId' => $section->id,
        ]) }}"
       class="mt-1 inline-block text-sm font-semibold text-indigo-700 underline">
        Manage offerings
    </a>
</td>
                            <td class="px-5 py-3 text-slate-700">
                                {{ $section->class_code ?: 'Unassigned' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-5 py-6 text-slate-600">
                                No sections assigned to this department yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection