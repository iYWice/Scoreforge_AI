<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Services\ActivityLogger;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SectionOfferingController extends Controller
{
    public function index(int $departmentId, int $sectionId): View
    {
        $department = DB::table('departments')
            ->where('id', $departmentId)
            ->first();

        abort_if($department === null, 404);

        $section = DB::table('classes')
            ->where('id', $sectionId)
            ->where('department_id', $departmentId)
            ->first(['id', 'name']);

        abort_if($section === null, 404);

        $teachers = DB::table('department_teacher as dt')
            ->join('users as u', 'u.id', '=', 'dt.teacher_id')
            ->where('dt.department_id', $departmentId)
            ->where('u.role', 'teacher')
            ->orderBy('u.lname')
            ->orderBy('u.fname')
            ->get(['u.id', 'u.fname', 'u.lname', 'u.email']);

        $offerings = DB::table('class_subjects as cs')
            ->leftJoin('subjects as s', 's.id', '=', 'cs.subject_id')
            ->leftJoin('users as u', 'u.id', '=', 'cs.teacher_id')
            ->where('cs.class_id', $sectionId)
            ->orderByDesc('cs.id')
            ->get([
                'cs.id',
                'cs.edp_code',
                'cs.academic_term',
                'cs.units',
                'cs.schedule',
                's.name as subject_name',
                'u.fname',
                'u.lname',
                'u.email as teacher_email',
            ]);

        return view('admin.departments.offerings', compact(
            'department',
            'section',
            'teachers',
            'offerings'
        ));
    }

    public function store(
        Request $request,
        int $departmentId,
        int $sectionId,
        ActivityLogger $logger
    ): RedirectResponse {
        $data = $request->validate([
            'academic_term' => ['required', 'string', 'max:80'],
            'subject_name'  => ['required', 'string', 'max:255'],
            'teacher_id'    => ['required', 'integer'],
            'edp_code'      => [
                'required',
                'string',
                'regex:/^[0-9]{5,6}$/',
                'unique:class_subjects,edp_code',
            ],
            'units'         => ['required', 'numeric', 'decimal:0,1', 'min:0.1', 'max:999.9'],
            'days'          => ['required', 'array', 'min:1', 'max:7'],
            'days.*'        => ['required', 'distinct', 'in:Mon,Tue,Wed,Thu,Fri,Sat,Sun'],
            'start_time'    => ['required', 'date_format:H:i'],
            'end_time'      => ['required', 'date_format:H:i', 'after:start_time'],
            'room'          => ['required', 'string', 'max:80'],
        ], [
            'edp_code.regex' => 'Enter the 5- or 6-digit EDP code, including any leading zero.',
            'edp_code.unique' => 'That EDP code already belongs to an offering.',
            'end_time.after' => 'The end time must be later than the start time.',
        ]);

        try {
            DB::transaction(function () use ($data, $departmentId, $sectionId, $logger) {
                $department = DB::table('departments')
                    ->where('id', $departmentId)
                    ->lockForUpdate()
                    ->first();

                abort_if($department === null, 404);

                if (! $department->is_active) {
                    throw ValidationException::withMessages([
                        'academic_term' => 'Reactivate this department before adding an offering.',
                    ]);
                }

                $section = DB::table('classes')
                    ->where('id', $sectionId)
                    ->where('department_id', $departmentId)
                    ->lockForUpdate()
                    ->first(['id']);

                abort_if($section === null, 404);

                $teacher = DB::table('department_teacher as dt')
                    ->join('users as u', 'u.id', '=', 'dt.teacher_id')
                    ->where('dt.department_id', $departmentId)
                    ->where('dt.teacher_id', $data['teacher_id'])
                    ->where('u.role', 'teacher')
                    ->lockForUpdate()
                    ->first(['u.id']);

                if ($teacher === null) {
                    throw ValidationException::withMessages([
                        'teacher_id' => 'Select a teacher assigned to this department.',
                    ]);
                }

                // Reuse the existing subject for another section or EDP code.
                $subject = Subject::firstOrCreate([
                    'name' => trim($data['subject_name']),
                ]);

                $week = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                $days = array_intersect($week, $data['days']);

                // Match the schedule format already used by AI-Q.
                $schedule = implode(', ', $days)
                    . ' | ' . $data['start_time'] . '-' . $data['end_time']
                    . ' | ' . trim($data['room']);

                $offeringId = DB::table('class_subjects')->insertGetId([
                    'class_id'      => $section->id,
                    'subject_id'    => $subject->id,
                    'teacher_id'    => $teacher->id,
                    'academic_term' => trim($data['academic_term']),
                    'units'         => $data['units'],
                    'edp_code'      => $data['edp_code'],
                    'schedule'      => $schedule,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);

                $logger->log(
                    'department.offering_created',
                    'Administrator created a section subject offering.',
                    null,
                    [
                        'department_id' => $departmentId,
                        'class_id'      => $section->id,
                        'offering_id'   => $offeringId,
                        'edp_code'      => $data['edp_code'],
                        'teacher_id'    => $teacher->id,
                    ]
                );
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            // Handle two admins submitting the same EDP code at the same time.
            if (DB::table('class_subjects')->where('edp_code', $data['edp_code'])->exists()) {
                throw ValidationException::withMessages([
                    'edp_code' => 'That EDP code already belongs to an offering.',
                ]);
            }

            throw $exception;
        }

        return to_route('admin.department-directory.offerings', [
            'departmentId' => $departmentId,
            'sectionId' => $sectionId,
        ])->with('success', 'Subject offering created.');
    }
}