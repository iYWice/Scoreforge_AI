<?php

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('filters teacher analytics by all classes, assigned departments, or one accessible class', function () {
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'teacher_id' => 'TCH-100',
        'fname' => 'Analytics',
        'lname' => 'Teacher',
    ]);
    $departmentTeacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create([
        'role' => 'student',
        'fname' => 'Scope',
        'lname' => 'Student',
    ]);

    $departmentId = DB::table('departments')->insertGetId([
        'code' => 'SCI',
        'name' => 'Science Department',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('department_teacher')->insert([
        'department_id' => $departmentId,
        'teacher_id' => $teacher->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $departmentClass = SchoolClass::create([
        'name' => 'Department Class',
        'created_by' => $departmentTeacher->id,
    ]);
    DB::table('classes')->where('id', $departmentClass->id)->update([
        'department_id' => $departmentId,
    ]);

    $teacherClass = SchoolClass::create([
        'name' => 'Teacher Class',
        'created_by' => $teacher->id,
    ]);

    $subject = Subject::create(['name' => 'Science']);
    $departmentExam = Exam::create([
        'title' => 'Department Exam',
        'subject_id' => $subject->id,
        'class_id' => $departmentClass->id,
        'exam_code' => 'DEPT-100',
        'total_items' => 10,
        'created_by' => $departmentTeacher->id,
    ]);
    $teacherExam = Exam::create([
        'title' => 'Teacher Exam',
        'subject_id' => $subject->id,
        'class_id' => $teacherClass->id,
        'exam_code' => 'OWN-100',
        'total_items' => 10,
        'created_by' => $teacher->id,
    ]);

    foreach ([$departmentExam, $teacherExam] as $exam) {
        ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'score' => 8,
            'total_score' => 10,
            'status' => 'completed',
            'submitted_at' => now(),
        ]);
    }

    $this->actingAs($teacher)
        ->get(route('teacher.analytics.index', ['scope' => 'all']))
        ->assertSuccessful()
        ->assertSee('Teacher Exam')
        ->assertDontSee('Department Exam')
        ->assertSee('Analytics Teacher')
        ->assertSee('TCH-100')
        ->assertSee('Science Department')
        ->assertSee('Role')
        ->assertSee('Teacher');

    $this->get(route('teacher.analytics.index', ['scope' => 'department']))
        ->assertSuccessful()
        ->assertSee('Department Exam')
        ->assertDontSee('Teacher Exam');

    $this->get(route('teacher.analytics.index', [
        'scope' => 'class',
        'class_id' => $departmentClass->id,
    ]))
        ->assertSuccessful()
        ->assertSee('Department Exam')
        ->assertDontSee('Teacher Exam');

    $this->get(route('teacher.analytics.index', [
        'scope' => 'class',
        'class_id' => SchoolClass::create(['name' => 'Unassigned Class'])->id,
    ]))->assertSessionHasErrors('class_id');

    $this->get(route('teacher.analytics.export', ['format' => 'pdf']))
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf');

    $this->get(route('teacher.analytics.index', ['scope' => 'all']))
        ->assertSuccessful()
        ->assertSee('Export PDF');
});
