<?php

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('allows an admin to create and update subjects', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Admin',
        'lname' => 'User',
    ]);
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($admin)
        ->post(route('admin.subjects.store'), [
            'name' => 'Mathematics',
            'teacher_ids' => [$teacher->id],
        ])
        ->assertSessionHasNoErrors();

    $subject = Subject::where('name', 'Mathematics')->firstOrFail();

    $this->actingAs($admin)
        ->patch(route('admin.subjects.update', $subject), [
            'name' => 'Advanced Mathematics',
            'teacher_ids' => [$teacher->id],
        ])
        ->assertSessionHasNoErrors();

    expect($subject->fresh()->name)->toBe('Advanced Mathematics');
});

it('shows subject class and exam pages to an admin', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Admin',
        'lname' => 'User',
    ]);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Page Test Subject']);
    $subject->teachers()->attach($teacher->id);
    SchoolClass::create([
        'name' => 'Page Test Class',
        'created_by' => $teacher->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.subjects.index'))
        ->assertSuccessful()
        ->assertSee('Assign Teachers')
        ->assertSee('Page Test Subject');

    $this->actingAs($admin)
        ->get(route('admin.classes.index'))
        ->assertSuccessful()
        ->assertSee('+ Add Class')
        ->assertSee('Edit / Assign Teacher')
        ->assertSee('Page Test Class');

    $this->actingAs($admin)
        ->get(route('admin.exams.index'))
        ->assertSuccessful();
});

it('shows the admin department directory as responsive department cards', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    DB::table('departments')->insert([
        [
            'code' => 'IT',
            'name' => 'Information Technology',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'code' => 'ENG',
            'name' => 'Engineering',
            'is_active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $this->actingAs($admin)
        ->get(route('admin.department-directory.index'))
        ->assertSuccessful()
        ->assertSee('Department directory')
        ->assertSee('Information Technology')
        ->assertSee('Engineering')
        ->assertSee('xl:grid-cols-3', false)
        ->assertSee('View teachers')
        ->assertSee('View sections')
        ->assertSee('Download CSV')
        ->assertSee('Download PDF');
});

it('allows an admin to delete a class with no students subjects or examinations', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $class = SchoolClass::create(['name' => 'Empty class']);

    $this->actingAs($admin)
        ->delete(route('admin.classes.destroy', $class))
        ->assertRedirect()
        ->assertSessionHas('success', 'Class deleted successfully.');

    $this->assertModelMissing($class);
});

it('prevents an admin from deleting a class that has a subject', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $subject = Subject::create(['name' => 'Mathematics']);
    $class = SchoolClass::create([
        'name' => 'Grade 7',
        'subject_id' => $subject->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.classes.destroy', $class))
        ->assertRedirect()
        ->assertSessionHasErrors([
            'class' => 'Class cannot be deleted while it has students, subjects, or examinations.',
        ]);

    $this->assertModelExists($class);
});

it('shows class subject offerings in the admin class list and prevents deletion', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Science']);
    $class = SchoolClass::create([
        'name' => 'Grade 8',
        'created_by' => $teacher->id,
    ]);

    ClassSubject::create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'edp_code' => '987654',
        'schedule' => 'Mon | 09:00-10:00',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.classes.index'))
        ->assertSuccessful()
        ->assertSee('Science');

    $this->actingAs($admin)
        ->delete(route('admin.classes.destroy', $class))
        ->assertRedirect()
        ->assertSessionHasErrors('class');

    $this->assertModelExists($class);
});

it('allows an admin to create another admin account', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Primary',
        'lname' => 'Admin',
    ]);

    $response = $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'fname' => 'Secondary',
            'lname' => 'Admin',
            'email' => 'secondary-admin@example.com',
            'role' => 'admin',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

    $response->assertRedirect()
        ->assertSessionHasNoErrors();

    $createdAdmin = User::where('email', 'secondary-admin@example.com')->firstOrFail();

    expect($createdAdmin->role)->toBe('admin')
        ->and($createdAdmin->student_id)->toBeNull()
        ->and($createdAdmin->teacher_id)->toBeNull();
});

it('allows an admin to create teacher and student accounts', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Primary',
        'lname' => 'Admin',
    ]);
    $departmentId = DB::table('departments')->insertGetId([
        'code' => 'TEST-DEPT',
        'name' => 'Test Department',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'fname' => 'Test',
            'lname' => 'Teacher',
            'email' => 'test-teacher@example.com',
            'role' => 'teacher',
            'account_id' => 'TCH-2001',
            'department_id' => $departmentId,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->actingAs($admin)
        ->post(route('admin.users.store'), [
            'fname' => 'Test',
            'lname' => 'Student',
            'email' => 'test-student@example.com',
            'role' => 'student',
            'account_id' => 'STU-2001',
            'department_id' => $departmentId,
            'year_level' => '1st Year',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(User::where('email', 'test-teacher@example.com')->firstOrFail()->teacher_id)->toBe('TCH-2001')
        ->and(User::where('email', 'test-student@example.com')->firstOrFail()->student_id)->toBe('STU-2001');
});

it('allows an admin to create a subject and assign teachers', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($admin)
        ->post(route('admin.subjects.store'), [
            'name' => 'Information Systems',
            'teacher_ids' => [$teacher->id],
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Subject created and assigned successfully.');

    $subject = Subject::where('name', 'Information Systems')->firstOrFail();

    expect($subject->teachers()->whereKey($teacher->id)->exists())->toBeTrue();
});

it('allows an admin to create a class and reassign it to another teacher', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $initialTeacher = User::factory()->create(['role' => 'teacher']);
    $replacementTeacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($admin)
        ->post(route('admin.classes.store'), [
            'name' => 'BSIT 3A',
            'created_by' => $initialTeacher->id,
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Class created successfully.');

    $class = SchoolClass::where('name', 'BSIT 3A')->firstOrFail();

    expect($class->teacher->is($initialTeacher))->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.classes.update', $class), [
            'name' => $class->name,
            'created_by' => $replacementTeacher->id,
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Class updated successfully.');

    expect($class->fresh()->teacher->is($replacementTeacher))->toBeTrue();
});

it('allows an admin to assign teachers to an existing subject', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $firstTeacher = User::factory()->create(['role' => 'teacher']);
    $secondTeacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create(['role' => 'student']);
    $subject = Subject::create(['name' => 'Information Systems']);
    $subject->teachers()->attach($firstTeacher->id);

    $this->actingAs($admin)
        ->patch(route('admin.subjects.teachers.assign', $subject), [
            'teacher_ids' => [$student->id],
        ])
        ->assertSessionHasErrors('teacher_ids.0');

    expect($subject->fresh()->teachers->modelKeys())->toBe([$firstTeacher->id]);

    $this->actingAs($admin)
        ->patch(route('admin.subjects.teachers.assign', $subject), [
            'teacher_ids' => [$secondTeacher->id],
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Subject teacher assignments updated successfully.');

    expect($subject->fresh()->teachers->modelKeys())->toBe([$secondTeacher->id])
        ->and($subject->fresh()->teachers->contains($student))->toBeFalse();
});

it('exports the main admin tables using the standardized PDF format', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    foreach ([
        'admin.users.export',
        'admin.subjects.export',
        'admin.exams.export',
    ] as $routeName) {
        $response = $this->actingAs($admin)
            ->get(route($routeName));

        $response
            ->assertSuccessful()
            ->assertHeader('content-type', 'application/pdf');

        expect($response->getContent())->toStartWith('%PDF-');
    }

    $this->actingAs($admin)
        ->get(route('admin.activity-logs.export', ['format' => 'pdf']))
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertSee('data-export-pdf-url="'.route('admin.users.export').'"', false)
        ->assertDontSee('>\n                Export PDF\n', false);
});
