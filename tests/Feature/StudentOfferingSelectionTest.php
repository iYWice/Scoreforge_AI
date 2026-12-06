<?php

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('new student sees every offering in a joined section and save remains available', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create(['role' => 'student']);
    $class = SchoolClass::create([
        'name' => 'BSIT 4H',
        'created_by' => $teacher->id,
    ]);

    $class->students()->attach($student->id);

    $subjectA = Subject::create(['name' => 'Database Systems']);
    $subjectB = Subject::create(['name' => 'Software Engineering']);

    $offeringA = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subjectA->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '111111',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $offeringB = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subjectB->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '222222',
        'schedule' => 'Tue | 10:00-11:00',
    ]);

    $offeringA->students()->attach($student->id);

    $this->actingAs($student)
        ->get(route('student.classes.show', $class))
        ->assertSuccessful()
        ->assertSee('aria-label="Open help and instructions"', false)
        ->assertSee('Student quick guide')
        ->assertSee('Join your class')
        ->assertSee('Database Systems')
        ->assertSee('Software Engineering')
        ->assertSee('Save selected offerings')
        ->assertSee('name="offering_ids[]" value="'.$offeringA->id.'"', false)
        ->assertSee('name="offering_ids[]" value="'.$offeringB->id.'"', false);
});

test('student can select only chosen offerings after joining a section', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create(['role' => 'student']);
    $class = SchoolClass::create([
        'name' => 'BSIT 4H',
        'created_by' => $teacher->id,
    ]);

    $class->students()->attach($student->id);

    $subjectA = Subject::create(['name' => 'Database Systems']);
    $subjectB = Subject::create(['name' => 'Software Engineering']);

    $offeringA = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subjectA->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '333333',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $offeringB = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subjectB->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '444444',
        'schedule' => 'Tue | 10:00-11:00',
    ]);

    $this->actingAs($student)
        ->put(route('student.classes.offerings.update', $class), [
            'offering_ids' => [$offeringB->id],
        ])
        ->assertRedirect();

    $this->assertDatabaseMissing('subject_enrollments', [
        'class_subject_id' => $offeringA->id,
        'student_id' => $student->id,
    ]);

    $this->assertDatabaseHas('subject_enrollments', [
        'class_subject_id' => $offeringB->id,
        'student_id' => $student->id,
    ]);
});
