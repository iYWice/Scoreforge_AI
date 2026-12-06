<?php

use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

function createTeacherClass(User $teacher, string $name): SchoolClass
{
    return SchoolClass::create([
        'name' => $name,
        'created_by' => $teacher->id,
    ]);
}

function enrollStudent(SchoolClass $class, User $student): void
{
    $class->students()->attach($student->id);
}

function validSubjectOfferingPayload(SchoolClass $class, array $studentIds): array
{
    $subject = Subject::create(['name' => 'Mathematics']);
    $subject->teachers()->attach($class->created_by);

    return [
        'subject_id' => $subject->id,
        'edp_code' => '123456',
        'class_id' => $class->id,
        'schedule_days' => ['Mon'],
        'start_time' => '09:00',
        'end_time' => '10:00',
        'student_ids' => $studentIds,
    ];
}

test('subject student choices include class membership for filtering', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $class = createTeacherClass($teacher, 'Class A');
    $student = User::factory()->create(['role' => 'student']);
    enrollStudent($class, $student);

    $response = $this->actingAs($teacher)->get(route('teacher.subjects.index'));

    $response->assertSuccessful();
    $response->assertSee('data-class-ids="'.$class->id.'"', false);
});

test('teacher can enroll only students from the selected class in a subject', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Mathematics']);
    $subject->teachers()->attach($teacher->id);
    $selectedClass = createTeacherClass($teacher, 'Class A');
    $otherClass = createTeacherClass($teacher, 'Class B');
    $selectedStudent = User::factory()->create(['role' => 'student']);
    $otherStudent = User::factory()->create(['role' => 'student']);
    enrollStudent($selectedClass, $selectedStudent);
    enrollStudent($otherClass, $otherStudent);

    $response = $this->actingAs($teacher)->post(
        route('teacher.subjects.store'),
        validSubjectOfferingPayload($selectedClass, [$selectedStudent->id, $otherStudent->id])
    );

    $response->assertSessionHasErrors('student_ids');
    $this->assertDatabaseMissing('class_subjects', ['edp_code' => '123456']);
});

test('teacher can update a subject roster only with students from its selected class', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $selectedClass = createTeacherClass($teacher, 'Class A');
    $otherClass = createTeacherClass($teacher, 'Class B');
    $otherStudent = User::factory()->create(['role' => 'student']);
    enrollStudent($otherClass, $otherStudent);
    $subject = Subject::create(['name' => 'Mathematics']);
    $subject->teachers()->attach($teacher->id);
    $offering = ClassSubject::create([
        'class_id' => $selectedClass->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '654321',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $response = $this->actingAs($teacher)->post(
        route('teacher.subjects.students.sync', $offering),
        [
            'class_id' => $selectedClass->id,
            'student_ids' => [$otherStudent->id],
        ]
    );

    $response->assertSessionHasErrors('student_ids');
    $this->assertDatabaseMissing('subject_enrollments', [
        'class_subject_id' => $offering->id,
        'student_id' => $otherStudent->id,
    ]);
});

test('teacher can edit their subject offering', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $class = createTeacherClass($teacher, 'Class A');
    $subject = Subject::create(['name' => 'Mathematics']);
    $subject->teachers()->attach($teacher->id);
    $offering = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '654321',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $response = $this->actingAs($teacher)->patch(
        route('teacher.subjects.update', $offering),
        [
            'subject_id' => $subject->id,
            'edp_code' => '123456',
            'class_id' => $class->id,
            'schedule_days' => ['Mon', 'Wed'],
            'start_time' => '10:00',
            'end_time' => '11:30',
            'room' => 'Room 205',
        ]
    );

    $response
        ->assertRedirect(route('teacher.subjects.index'))
        ->assertSessionHas('success', 'Subject updated successfully.');

    $offering->refresh();

    expect($offering->edp_code)->toBe('123456')
        ->and($offering->schedule)->toBe('Mon, Wed | 10:00-11:30 | Room 205')
        ->and($offering->subject->name)->toBe('Mathematics');
});

test('teacher can edit their class name', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $class = createTeacherClass($teacher, 'Class A');

    $response = $this->actingAs($teacher)->patch(
        route('teacher.classes.update', $class),
        ['name' => 'BSIT 3A']
    );

    $response
        ->assertRedirect()
        ->assertSessionHas('success', 'Class updated successfully.');

    expect($class->refresh()->name)->toBe('BSIT 3A');
});

test('teacher can search and sort their classes', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $classZ = SchoolClass::create([
        'name' => 'Zeta Section',
        'created_by' => $teacher->id,
        'class_code' => 'ZETA01',
    ]);
    $classA = SchoolClass::create([
        'name' => 'Alpha Section',
        'created_by' => $teacher->id,
        'class_code' => 'ALPHA1',
    ]);

    $this->actingAs($teacher)
        ->get(route('teacher.classes.index', ['sort' => 'name_asc']))
        ->assertSuccessful()
        ->assertSeeInOrder(['Alpha Section', 'Zeta Section'])
        ->assertSee('name="sort"', false)
        ->assertSee('name="search"', false)
        ->assertDontSee('name="date_from"', false)
        ->assertDontSee('name="date_to"', false)
        ->assertSee('Name: A to Z');

    $this->get(route('teacher.classes.index', ['search' => 'ZETA01']))
        ->assertSuccessful()
        ->assertSee('Zeta Section')
        ->assertDontSee('Alpha Section');

    $this->get(route('teacher.classes.index', ['search' => 'Alpha']))
        ->assertSuccessful()
        ->assertSee('Alpha Section')
        ->assertDontSee('Zeta Section');

    $this->get(route('teacher.classes.index', ['sort' => 'invalid']))
        ->assertSessionHasErrors('sort');

    expect($classA->exists)->toBeTrue()
        ->and($classZ->exists)->toBeTrue();
});

test('teacher cannot edit another teachers class', function () {
    $owner = User::factory()->create(['role' => 'teacher']);
    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    $class = createTeacherClass($owner, 'Class A');

    $this->actingAs($otherTeacher)
        ->patch(route('teacher.classes.update', $class), ['name' => 'Changed'])
        ->assertForbidden();

    expect($class->refresh()->name)->toBe('Class A');
});

test('assigned teacher can find a section and only sees their offering students and exams', function () {
    $sectionOwner = User::factory()->create(['role' => 'admin']);
    $assignedTeacher = User::factory()->create(['role' => 'teacher']);
    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    $assignedStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Assigned',
        'lname' => 'Student',
    ]);
    $otherStudent = User::factory()->create([
        'role' => 'student',
        'fname' => 'Other',
        'lname' => 'Student',
    ]);
    $class = SchoolClass::create([
        'name' => 'BSIT 4H',
        'created_by' => $sectionOwner->id,
        'class_code' => 'BSIT4H',
    ]);
    enrollStudent($class, $assignedStudent);
    enrollStudent($class, $otherStudent);
    $subject = Subject::create(['name' => 'IT Elective']);
    $assignedOffering = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $assignedTeacher->id,
        'edp_code' => '07088',
        'schedule' => 'Mon | 09:00-10:00',
    ]);
    $otherOffering = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $otherTeacher->id,
        'edp_code' => '07096',
        'schedule' => 'Tue | 09:00-10:00',
    ]);
    $assignedOffering->students()->attach($assignedStudent->id);
    $otherOffering->students()->attach($otherStudent->id);
    $assignedExam = Exam::create([
        'title' => 'Assigned Offering Exam',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'class_subject_id' => $assignedOffering->id,
        'exam_code' => 'OFFER-88',
        'total_items' => 10,
        'created_by' => $assignedTeacher->id,
    ]);
    Exam::create([
        'title' => 'Other Offering Exam',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'class_subject_id' => $otherOffering->id,
        'exam_code' => 'OFFER-96',
        'total_items' => 10,
        'created_by' => $otherTeacher->id,
    ]);

    $this->actingAs($assignedTeacher)
        ->get(route('teacher.classes.index'))
        ->assertSuccessful()
        ->assertSee('BSIT 4H')
        ->assertDontSee('Edit class');

    $this->get(route('teacher.classes.show', $class))
        ->assertSuccessful()
        ->assertSee('Assigned Student')
        ->assertDontSee('Other Student')
        ->assertSee($assignedExam->title)
        ->assertDontSee('Other Offering Exam')
        ->assertSee(route('teacher.exams.create', ['offering' => $assignedOffering->id]), false)
        ->assertDontSee(route('teacher.exams.create', ['offering' => $otherOffering->id]), false)
        ->assertDontSee('Remove from class')
        ->assertDontSee('Export Class CSV');

    $this->delete(route('teacher.classes.students.remove', [$class, $assignedStudent]))
        ->assertForbidden();

    $this->patch(route('teacher.classes.update', $class), ['name' => 'Changed Section'])
        ->assertForbidden();
});

test('exam create form preselects the offering id from its query string', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $class = createTeacherClass($teacher, 'Class A');
    $subject = Subject::create(['name' => 'Mathematics']);
    $offering = ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '07088',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $response = $this->actingAs($teacher)
        ->get(route('teacher.exams.create', ['offering' => $offering->id]))
        ->assertSuccessful()
        ->assertSee('EDP 07088');

    expect(preg_match(
        '/<option\s+value="'.$offering->id.'"\s+selected\s*>/s',
        $response->getContent()
    ))->toBe(1);
});
