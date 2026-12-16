<?php

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Carbon;

it('filters admin users by created date and existing criteria', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $matchingUser = User::factory()->create([
        'role' => 'student',
        'fname' => 'Morgan',
        'lname' => 'Range',
        'email' => 'morgan.range@example.com',
    ]);
    $outsideUser = User::factory()->create([
        'role' => 'student',
        'fname' => 'Taylor',
        'lname' => 'Earlier',
        'email' => 'taylor.earlier@example.com',
    ]);

    $matchingUser->forceFill(['created_at' => Carbon::parse('2026-01-15 12:30:00')])->saveQuietly();
    $outsideUser->forceFill(['created_at' => Carbon::parse('2026-01-14 12:30:00')])->saveQuietly();

    $this->actingAs($admin)
        ->get(route('admin.users.index', [
            'search' => 'Morgan',
            'role' => 'student',
            'date_from' => '2026-01-15T12:00',
            'date_to' => '2026-01-15T13:00',
        ]))
        ->assertSuccessful()
        ->assertSee('Morgan Range')
        ->assertDontSee('Taylor Earlier')
        ->assertSee('name="date_from"', false)
        ->assertSee('name="date_to"', false);
});

it('filters admin classes and subjects by their creation date', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $matchingClass = SchoolClass::create(['name' => 'Current Class']);
    $outsideClass = SchoolClass::create(['name' => 'Old Class']);
    $matchingSubject = Subject::create(['name' => 'Current Subject']);
    $outsideSubject = Subject::create(['name' => 'Old Subject']);

    $matchingCreatedAt = Carbon::parse('2026-02-10 09:30:00');
    $outsideCreatedAt = Carbon::parse('2026-02-09 09:30:00');

    $matchingClass->forceFill(['created_at' => $matchingCreatedAt])->saveQuietly();
    $outsideClass->forceFill(['created_at' => $outsideCreatedAt])->saveQuietly();
    $matchingSubject->forceFill(['created_at' => $matchingCreatedAt])->saveQuietly();
    $outsideSubject->forceFill(['created_at' => $outsideCreatedAt])->saveQuietly();

    $this->actingAs($admin)
        ->get(route('admin.classes.index', [
            'date_from' => '2026-02-10T09:00',
            'date_to' => '2026-02-10T10:00',
        ]))
        ->assertSuccessful()
        ->assertSee('Current Class')
        ->assertDontSee('Old Class')
        ->assertSee('name="date_from"', false)
        ->assertSee('name="date_to"', false);

    $this->actingAs($admin)
        ->get(route('admin.subjects.index', [
            'date_from' => '2026-02-10T09:00',
            'date_to' => '2026-02-10T10:00',
        ]))
        ->assertSuccessful()
        ->assertSee('Current Subject')
        ->assertDontSee('Old Subject')
        ->assertSee('name="date_from"', false)
        ->assertSee('name="date_to"', false);
});

it('shows existing result report actions on both role dashboards', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'fname' => 'Report',
        'lname' => 'Student',
    ]);

    $this->actingAs($student)
        ->get(route('student.dashboard'))
        ->assertSuccessful()
        ->assertSee('Role')
        ->assertSee('Student')
        ->assertSee('Download my results')
        ->assertSee(route('student.exam-history.export'));

    $teacher = User::factory()->create([
        'role' => 'teacher',
        'fname' => 'Report',
        'lname' => 'Teacher',
    ]);
    $subject = Subject::create(['name' => 'Reporting']);
    $class = SchoolClass::create(['name' => 'Reporting Class']);
    $exam = Exam::create([
        'title' => 'Reporting Exam',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'exam_code' => 'REPORT-01',
        'total_items' => 10,
        'created_by' => $teacher->id,
    ]);
    ExamAttempt::create([
        'exam_id' => $exam->id,
        'student_id' => $student->id,
        'score' => 8,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => now(),
    ]);

    $this->actingAs($teacher)
        ->get(route('teacher.dashboard'))
        ->assertSuccessful()
        ->assertSee('Role')
        ->assertSee('Teacher')
        ->assertSee('Class or exam report')
        ->assertSee(route('teacher.analytics.export'));

    $this->actingAs($teacher)
        ->get(route('teacher.analytics.index'))
        ->assertSuccessful()
        ->assertSee('Recent score trend')
        ->assertSee('Recent exam score chart for Report Student')
        ->assertSee('Reporting Exam');
});

it('exports student submitted timestamps without ISO Z or microseconds', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Timestamp Subject']);
    $class = SchoolClass::create(['name' => 'Timestamp Class']);
    $exam = Exam::create([
        'title' => 'Timestamp Exam',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'exam_code' => 'TIMESTAMP-01',
        'total_items' => 10,
        'created_by' => $teacher->id,
        'status' => 'published',
    ]);

    ExamAttempt::create([
        'exam_id' => $exam->id,
        'student_id' => $student->id,
        'score' => 8,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-12-16 10:30:45'),
    ]);

    $response = $this->actingAs($student)
        ->get(route('student.exam-history.export', ['format' => 'xlsx']))
        ->assertSuccessful()
        ->assertJsonStructure(['filename', 'rows']);

    $rows = $response->json('rows');
    $submittedRow = collect($rows)->first(fn (array $row): bool => ($row[0] ?? null) === 'Timestamp Exam');

    expect($submittedRow[6])->toBe('2026-12-16 10:30:45');
    expect($submittedRow[6])->not->toContain('Z')->not->toContain('.');
});
