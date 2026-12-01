@extends('layouts.app')

@section('title', $department->name . ' | AI-Q')
@section('page-title', 'Department Teachers')

@section('content')
<div class="mx-auto max-w-5xl space-y-5">

    <a href="{{ route('admin.department-directory.index') }}"
       class="inline-block text-sm font-semibold text-indigo-700 underline">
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

    @if($department->is_active && $availableTeachers->isNotEmpty())
        <form method="POST"
              action="{{ route('admin.department-directory.teachers.assign', $department->id) }}"
              class="aiq-panel rounded-2xl p-5 sm:p-6">

            @csrf

            <label for="teacher_user_id"
                   class="block text-sm font-semibold text-slate-800">
                Assign a teacher
            </label>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <select id="teacher_user_id"
                        name="teacher_user_id"
                        required
                        @error('teacher_user_id') aria-invalid="true" @enderror
                        class="aiq-field min-w-0 flex-1 rounded-xl
                               border-slate-300 bg-white">

                    <option value="">Select a teacher</option>

                    @foreach($availableTeachers as $teacher)
                        <option value="{{ $teacher->id }}"
                                @selected((string) old('teacher_user_id') === (string) $teacher->id)>
                            {{ trim($teacher->fname . ' ' . $teacher->lname) ?: $teacher->email }}
                            — {{ $teacher->school_id ?: $teacher->email }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="aiq-button aiq-button-primary rounded-xl
                               bg-indigo-600 px-4 py-2 text-sm
                               font-semibold text-white">
                    Assign teacher
                </button>
            </div>
        </form>
    @elseif(! $department->is_active)
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            This department is inactive. Reactivate it to assign more teachers.
        </p>
    @else
        <p class="aiq-panel rounded-xl p-4 text-sm text-slate-700">
            No additional teacher accounts are available to assign.
        </p>
    @endif

    @error('teacher_user_id')
        <p role="alert" class="text-sm font-semibold text-rose-700">
            {{ $message }}
        </p>
    @enderror

    <section class="aiq-panel overflow-hidden rounded-2xl bg-white">
        <h2 class="px-5 py-4 text-lg font-bold text-slate-900">
            Teacher roster ({{ $assignedTeachers->count() }})
        </h2>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th scope="col" class="px-5 py-3">Teacher</th>
                        <th scope="col" class="px-5 py-3">School ID</th>
                        <th scope="col" class="px-5 py-3">Email</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @forelse($assignedTeachers as $teacher)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-900">
                                {{ trim($teacher->fname . ' ' . $teacher->lname) ?: $teacher->email }}
                            </td>
                            <td class="px-5 py-3 text-slate-700">
                                {{ $teacher->school_id ?: 'Unassigned' }}
                            </td>
                            <td class="px-5 py-3 text-slate-700">
                                {{ $teacher->email }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-6 text-slate-600">
                                No teachers have been assigned to this department.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection