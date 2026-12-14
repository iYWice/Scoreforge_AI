<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DepartmentDirectoryController extends Controller
{
    public function index(): View
    {
        $departments = DB::table('departments')
            ->orderBy('name')
            ->get();

        return view('admin.departments.directory', [
            'departments' => $departments,
        ]);
    }

    public function update(
        Request $request,
        int $departmentId,
        ActivityLogger $logger
    ): RedirectResponse {
        $department = DB::table('departments')
            ->where('id', $departmentId)
            ->first();

        abort_if($department === null, 404);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:32',
                Rule::unique('departments', 'code')->ignore($department->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        DB::table('departments')
            ->where('id', $department->id)
            ->update([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'is_active' => (bool) $validated['is_active'],
                'updated_at' => now(),
            ]);

        $logger->log(
            'department.updated',
            'Administrator updated a department.',
            null,
            [
                'department_id' => $department->id,
                'code' => $validated['code'],
                'is_active' => (bool) $validated['is_active'],
            ]
        );

        return to_route('admin.department-directory.index')
            ->with('success', 'Department updated successfully.');
    }

    public function teachers(int $departmentId): View
    {
        $department = DB::table('departments')
            ->where('id', $departmentId)
            ->first();

        abort_if($department === null, 404);

        $assignedTeachers = DB::table('department_teacher as dt')
            ->join('users as u', 'u.id', '=', 'dt.teacher_id')
            ->where('dt.department_id', $departmentId)
            ->where('u.role', 'teacher')
            ->orderBy('u.lname')
            ->orderBy('u.fname')
            ->get([
                'u.id',
                'u.fname',
                'u.lname',
                'u.email',
                'u.teacher_id as school_id',
            ]);

        $availableTeachers = collect();

        if ($department->is_active) {
            $availableTeachers = DB::table('users as u')
                ->where('u.role', 'teacher')
                ->whereNotExists(function ($query) use ($departmentId) {
                    $query->selectRaw('1')
                        ->from('department_teacher as dt')
                        ->whereColumn('dt.teacher_id', 'u.id')
                        ->where('dt.department_id', $departmentId);
                })
                ->orderBy('u.lname')
                ->orderBy('u.fname')
                ->get([
                    'u.id',
                    'u.fname',
                    'u.lname',
                    'u.email',
                    'u.teacher_id as school_id',
                ]);
        }

        return view('admin.departments.teachers', compact(
            'department',
            'assignedTeachers',
            'availableTeachers'
        ));
    }

    public function assignTeacher(
        Request $request,
        int $departmentId,
        ActivityLogger $logger
    ): RedirectResponse {
        $validated = $request->validate([
            'teacher_user_id' => ['required', 'integer'],
        ], [
            'teacher_user_id.required' => 'Select a teacher to assign.',
        ]);

        $added = DB::transaction(function () use (
            $departmentId,
            $validated,
            $logger
        ) {
            $department = DB::table('departments')
                ->where('id', $departmentId)
                ->lockForUpdate()
                ->first();

            abort_if($department === null, 404);

            if (! $department->is_active) {
                throw ValidationException::withMessages([
                    'teacher_user_id' => 'Reactivate this department before assigning a teacher.',
                ]);
            }

            $teacher = DB::table('users')
                ->where('id', $validated['teacher_user_id'])
                ->where('role', 'teacher')
                ->lockForUpdate()
                ->first(['id']);

            if ($teacher === null) {
                throw ValidationException::withMessages([
                    'teacher_user_id' => 'Select an existing teacher account.',
                ]);
            }

            $assignment = [
                'department_id' => $department->id,
                'teacher_id' => $teacher->id,
            ];

            if (DB::table('department_teacher')->where($assignment)->exists()) {
                return false;
            }

            DB::table('department_teacher')->insert($assignment);

            $logger->log(
                'department.teacher_assigned',
                'Administrator assigned a teacher to a department.',
                null,
                [
                    'department_id' => $department->id,
                    'teacher_user_id' => $teacher->id,
                ]
            );

            return true;
        }, 3);

        return to_route('admin.department-directory.teachers', $departmentId)
            ->with('success', $added
                ? 'Teacher assigned successfully.'
                : 'This teacher is already on the department roster.');
    }

    public function sections(int $departmentId): View
    {
        $department = DB::table('departments')
            ->where('id', $departmentId)
            ->first();

        abort_if($department === null, 404);

        $assignedSections = DB::table('classes')
            ->where('department_id', $departmentId)
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'class_code']);

        $availableSections = collect();

        if ($department->is_active) {
            $availableSections = DB::table('classes')
                ->whereNull('department_id')
                ->orderBy('name')
                ->orderBy('id')
                ->get(['id', 'name', 'class_code']);
        }

        return view('admin.departments.sections', compact(
            'department',
            'assignedSections',
            'availableSections'
        ));
    }

    public function assignSection(
        Request $request,
        int $departmentId,
        ActivityLogger $logger
    ): RedirectResponse {
        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'min:1'],
        ], [
            'class_id.required' => 'Select a section to assign.',
        ]);

        $added = DB::transaction(function () use (
            $departmentId,
            $validated,
            $logger
        ) {
            $department = DB::table('departments')
                ->where('id', $departmentId)
                ->lockForUpdate()
                ->first();

            abort_if($department === null, 404);

            if (! $department->is_active) {
                throw ValidationException::withMessages([
                    'class_id' => 'Reactivate this department before assigning a section.',
                ]);
            }

            $section = DB::table('classes')
                ->where('id', $validated['class_id'])
                ->lockForUpdate()
                ->first(['id', 'name', 'department_id']);

            if ($section === null) {
                throw ValidationException::withMessages([
                    'class_id' => 'This section no longer exists. Select another section.',
                ]);
            }

            if ($section->department_id !== null) {
                if ((int) $section->department_id === $departmentId) {
                    return false;
                }

                throw ValidationException::withMessages([
                    'class_id' => 'This section is already assigned to another department.',
                ]);
            }

            DB::table('classes')
                ->where('id', $section->id)
                ->update([
                    'department_id' => $departmentId,
                    'updated_at' => now(),
                ]);

            $logger->log(
                'department.section_assigned',
                'Administrator assigned a section to a department.',
                null,
                [
                    'department_id' => $departmentId,
                    'class_id' => $section->id,
                ]
            );

            return true;
        }, 3);

        return to_route('admin.department-directory.sections', $departmentId)
            ->with('success', $added
                ? 'Section assigned successfully.'
                : 'This section is already assigned to the department.');
    }

    public function export(int $departmentId)
    {
        $department = DB::table('departments')->where('id', $departmentId)->first();
        abort_if($department === null, 404);

        $teachers = DB::table('department_teacher as dt')
            ->join('users as u', 'u.id', '=', 'dt.teacher_id')
            ->where('dt.department_id', $departmentId)
            ->get(['u.fname', 'u.lname', 'u.email', 'u.teacher_id']);

        $sections = DB::table('classes')
            ->where('department_id', $departmentId)
            ->get(['id', 'name', 'class_code']);

        $format = request()->string('format')->toString();
        $generatedAt = now();
        $filename = 'department-'.$department->code.'-'.$generatedAt->format('Ymd-His');

        if ($format === 'xlsx') {
            $rows = [
                ['Department', $department->name],
                ['Code', $department->code],
                ['Generated At', $generatedAt->format('Y-m-d h:i A')],
                [],
                ['Type', 'Name', 'Code', 'Email'],
            ];

            foreach ($teachers as $teacher) {
                $rows[] = [
                    'Teacher',
                    trim($teacher->fname.' '.$teacher->lname),
                    $teacher->teacher_id,
                    $teacher->email,
                ];
            }

            foreach ($sections as $section) {
                $rows[] = ['Section', $section->name, $section->class_code, ''];
            }

            return response()->json([
                'filename' => 'department-'.Str::slug($department->code).'-'.$generatedAt->format('Ymd-His').'.xlsx',
                'rows' => $rows,
            ]);
        }

        $format = $format === 'pdf' ? 'pdf' : 'csv';

        if ($format === 'pdf') {
            $html = view('reports.department', compact('department', 'teachers', 'sections'))->render();
            $pdfCacheDirectory = storage_path('framework/cache/dompdf');
            File::ensureDirectoryExists($pdfCacheDirectory);

            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $options->setTempDir($pdfCacheDirectory);
            $options->setFontCache($pdfCacheDirectory);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($department, $teachers, $sections): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Department', $department->name]);
            fputcsv($stream, ['Code', $department->code]);
            fputcsv($stream, ['Generated At', now()->format('Y-m-d h:i A')]);
            fputcsv($stream, []);
            fputcsv($stream, ['Type', 'Name', 'Code', 'Email']);
            foreach ($teachers as $teacher) {
                fputcsv($stream, ['Teacher', trim($teacher->fname.' '.$teacher->lname), $teacher->teacher_id, $teacher->email]);
            }
            foreach ($sections as $section) {
                fputcsv($stream, ['Section', $section->name, $section->class_code, '']);
            }
            fclose($stream);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
