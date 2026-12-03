@extends('layouts.app')

@section('title', 'Departments | AI-Q')
@section('page-title', 'Departments')

@section('content')
<div class="mx-auto max-w-5xl space-y-5">

    <header class="aiq-panel rounded-2xl p-5 sm:p-6">
        <h1 class="text-2xl font-bold text-slate-900">
            Departments
        </h1>

        <p class="mt-1 text-sm text-slate-600">
            {{ $departments->count() }} departments
            &middot;
            {{ $departments->where('is_active', 1)->count() }} active
        </p>
    </header>

    @if(session('success'))
        <p role="status"
           class="aiq-alert aiq-alert-success rounded-xl bg-emerald-50
                  px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </p>
    @endif

    <section aria-label="Department directory"
             class="aiq-panel overflow-hidden rounded-2xl bg-white">

        <ul class="divide-y divide-slate-200">
            @forelse($departments as $department)
                @php
                    $editingThisRow = $errors->any()
                        && (string) old('editing_department_id') === (string) $department->id;

                    $selectedStatus = $editingThisRow
                        ? (string) old('is_active', $department->is_active)
                        : (string) $department->is_active;
                @endphp

                <li class="p-4 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-semibold text-slate-900">
                                {{ $department->name }}
                            </h2>

                            <p class="mt-1 text-xs font-medium text-slate-500">
                                {{ $department->code }}
                            </p>
                        </div>

                        <span @class([
                            'rounded-full px-3 py-1 text-xs font-semibold',
                            'bg-emerald-50 text-emerald-700' => $department->is_active,
                            'bg-slate-100 text-slate-600' => !$department->is_active,
                        ])>
                            {{ $department->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
<div class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
    <a href="{{ route('admin.department-directory.teachers', $department->id) }}"
       class="text-sm font-semibold text-indigo-700 underline">
        View teachers
    </a>

    <a href="{{ route('admin.department-directory.sections', $department->id) }}"
       class="text-sm font-semibold text-indigo-700 underline">
        View sections
    </a>

    <a href="{{ route('admin.department-directory.export', [$department->id, 'format' => 'csv']) }}"
       class="text-sm font-semibold text-slate-700 underline">
        CSV report
    </a>

    <a href="{{ route('admin.department-directory.export', [$department->id, 'format' => 'pdf']) }}"
       target="_blank"
       class="text-sm font-semibold text-rose-700 underline">
        PDF report
    </a>
</div>
                    <details class="mt-3" @if($editingThisRow) open @endif>
                        <summary class="w-fit cursor-pointer text-sm font-semibold
                                        text-indigo-700">
                            Edit department
                        </summary>

                        <form method="POST"
                              action="{{ route('admin.department-directory.update', $department->id) }}"
                              class="mt-4 grid gap-4 rounded-xl border border-slate-200
                                     bg-slate-50 p-4 sm:grid-cols-2">

                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="editing_department_id"
                                   value="{{ $department->id }}">

                            @if($editingThisRow)
                                <ul role="alert"
                                    class="list-inside list-disc text-sm text-rose-700 sm:col-span-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <label class="block text-sm font-semibold text-slate-700">
                                Department code

                                <input type="text"
                                       name="code"
                                       required
                                       maxlength="32"
                                       value="{{ $editingThisRow ? old('code') : $department->code }}"
                                       class="aiq-field mt-1 block w-full rounded-xl
                                              border-slate-300 bg-white">
                            </label>

                            <label class="block text-sm font-semibold text-slate-700">
                                Department name

                                <input type="text"
                                       name="name"
                                       required
                                       maxlength="255"
                                       value="{{ $editingThisRow ? old('name') : $department->name }}"
                                       class="aiq-field mt-1 block w-full rounded-xl
                                              border-slate-300 bg-white">
                            </label>

                            <label class="block text-sm font-semibold text-slate-700">
                                Status

                                <select name="is_active"
                                        class="aiq-field mt-1 block w-full rounded-xl
                                               border-slate-300 bg-white">
                                    <option value="1" @selected($selectedStatus === '1')>
                                        Active
                                    </option>
                                    <option value="0" @selected($selectedStatus === '0')>
                                        Inactive
                                    </option>
                                </select>
                            </label>

                            <div class="flex items-end">
                                <button type="submit"
                                        class="aiq-button aiq-button-primary rounded-xl
                                               bg-indigo-600 px-4 py-2 text-sm
                                               font-semibold text-white">
                                    Save changes
                                </button>
                            </div>
                        </form>
                    </details>
                </li>
            @empty
                <li class="p-6 text-sm text-slate-600">
                    No departments have been added yet.
                </li>
            @endforelse
        </ul>
    </section>
</div>
@endsection