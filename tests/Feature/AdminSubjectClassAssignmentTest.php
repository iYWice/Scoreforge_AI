<?php

use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

it('allows an admin to assign and unassign classes for a subject', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Programming']);
    $class = SchoolClass::create([
        'name' => 'BSIT 1A',
        'created_by' => $teacher->id,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.subjects.classes.assign', $subject), [
            'class_ids' => [$class->id],
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('class_subjects', [
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.subjects.classes.assign', $subject), [
            'class_ids' => [],
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(ClassSubject::where('subject_id', $subject->id)->exists())->toBeFalse();
});
