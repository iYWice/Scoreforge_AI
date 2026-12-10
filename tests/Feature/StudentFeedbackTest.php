<?php

use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\StudentPerformanceAnalysis;
use App\Models\Subject;
use App\Models\User;

it('shows overall feedback and lets a student filter and order feedback', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'fname' => 'Jamie',
        'lname' => 'Student',
    ]);
    $teacherA = User::factory()->create([
        'role' => 'teacher',
        'fname' => 'Alex',
        'lname' => 'Teacher',
    ]);
    $teacherB = User::factory()->create([
        'role' => 'teacher',
        'fname' => 'Blair',
        'lname' => 'Teacher',
    ]);

    $classA = SchoolClass::create([
        'name' => 'Alpha Class',
        'created_by' => $teacherA->id,
    ]);
    $classB = SchoolClass::create([
        'name' => 'Beta Class',
        'created_by' => $teacherB->id,
    ]);
    $subjectA = Subject::create(['name' => 'Algebra']);
    $subjectB = Subject::create(['name' => 'Biology']);

    $offeringA = ClassSubject::create([
        'class_id' => $classA->id,
        'subject_id' => $subjectA->id,
        'teacher_id' => $teacherA->id,
        'edp_code' => 'FB-1001',
        'schedule' => 'Monday',
    ]);
    $offeringB = ClassSubject::create([
        'class_id' => $classB->id,
        'subject_id' => $subjectB->id,
        'teacher_id' => $teacherB->id,
        'edp_code' => 'FB-1002',
        'schedule' => 'Tuesday',
    ]);
    $offeringA->students()->attach($student->id);
    $offeringB->students()->attach($student->id);

    $examA = Exam::create([
        'title' => 'Algebra Review',
        'subject_id' => $subjectA->id,
        'class_id' => $classA->id,
        'class_subject_id' => $offeringA->id,
        'exam_code' => 'FB-EXAM-1001',
        'total_items' => 10,
        'created_by' => $teacherA->id,
    ]);
    $examB = Exam::create([
        'title' => 'Biology Review',
        'subject_id' => $subjectB->id,
        'class_id' => $classB->id,
        'class_subject_id' => $offeringB->id,
        'exam_code' => 'FB-EXAM-1002',
        'total_items' => 10,
        'created_by' => $teacherB->id,
    ]);

    $attemptA = ExamAttempt::create([
        'exam_id' => $examA->id,
        'student_id' => $student->id,
        'score' => 8,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => now()->subDays(2),
    ]);
    $attemptB = ExamAttempt::create([
        'exam_id' => $examB->id,
        'student_id' => $student->id,
        'score' => 7,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => now()->subDay(),
    ]);

    StudentPerformanceAnalysis::create([
        'student_id' => $student->id,
        'teacher_id' => $teacherA->id,
        'scope' => 'overall',
        'method' => 'manual',
        'content' => 'Overall feedback across your courses.',
        'sent_at' => now()->subDays(3),
    ]);
    StudentPerformanceAnalysis::create([
        'student_id' => $student->id,
        'teacher_id' => $teacherA->id,
        'exam_attempt_id' => $attemptA->id,
        'scope' => 'exam',
        'method' => 'manual',
        'content' => 'Algebra review feedback.',
        'sent_at' => now()->subDays(2),
    ]);
    StudentPerformanceAnalysis::create([
        'student_id' => $student->id,
        'teacher_id' => $teacherB->id,
        'exam_attempt_id' => $attemptB->id,
        'scope' => 'exam',
        'method' => 'manual',
        'content' => 'Biology review feedback.',
        'sent_at' => now()->subDay(),
    ]);

    $this->actingAs($student)
        ->get(route('student.feedback.index'))
        ->assertSuccessful()
        ->assertSee('Overall feedback across your courses.')
        ->assertSee('Overall performance')
        ->assertSee('Algebra')
        ->assertSee('Alpha Class')
        ->assertSee('Alex Teacher')
        ->assertSee('Blair Teacher')
        ->assertSeeInOrder([
            'Biology review feedback.',
            'Algebra review feedback.',
            'Overall feedback across your courses.',
        ]);

    $this->get(route('student.feedback.index', [
        'subject_id' => $subjectA->id,
    ]))
        ->assertSuccessful()
        ->assertSee('Algebra review feedback.')
        ->assertDontSee('Biology review feedback.')
        ->assertDontSee('Overall feedback across your courses.');

    $this->get(route('student.feedback.index', [
        'class_id' => $classB->id,
    ]))
        ->assertSuccessful()
        ->assertSee('Biology review feedback.')
        ->assertDontSee('Algebra review feedback.');

    $this->get(route('student.feedback.index', [
        'teacher_id' => $teacherA->id,
        'sort' => 'oldest',
    ]))
        ->assertSuccessful()
        ->assertSeeInOrder([
            'Overall feedback across your courses.',
            'Algebra review feedback.',
        ])
        ->assertDontSee('Biology review feedback.');
});
