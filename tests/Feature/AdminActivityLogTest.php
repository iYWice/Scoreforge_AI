<?php

use App\Models\ActivityLog;
use App\Models\User;

it('shows account ids in admin user management', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Admin',
        'lname' => 'User',
    ]);

    $student = User::factory()->create([
        'role' => 'student',
        'fname' => 'Student',
        'lname' => 'One',
        'student_id' => 'STU-1001',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertSuccessful()
        ->assertSee('STU-1001');
});

it('exports activity logs without ip addresses', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Admin',
        'lname' => 'User',
    ]);

    ActivityLog::create([
        'user_id' => $admin->id,
        'action' => 'test.action',
        'description' => 'Test activity',
        'ip_address' => '203.0.113.10',
    ]);

    $response = $this->actingAs($admin)
        ->get(route('admin.activity-logs.export'));

    $response->assertSuccessful();

    ob_start();
    $response->sendContent();
    $csv = ob_get_clean();

    expect($csv)->toContain('Log ID')
        ->not->toContain('IP Address')
        ->not->toContain('203.0.113.10');
});

it('shows all recorded activity logs on the admin activity logs page', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'fname' => 'Admin',
        'lname' => 'User',
    ]);

    foreach (range(1, 25) as $number) {
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'test.action_'.$number,
            'description' => 'Activity record '.$number,
        ]);
    }

    ActivityLog::create([
        'user_id' => $admin->id,
        'action' => 'test.nested_properties',
        'description' => 'Activity with structured properties',
        'properties' => [
            'changed_fields' => ['name' => ['before' => 'Old', 'after' => 'New']],
        ],
    ]);

    $response = $this->actingAs($admin)
        ->get(route('admin.activity-logs.index'));

    $response->assertSuccessful()
        ->assertSee('Activity record 1')
        ->assertSee('Activity record 25')
        ->assertSee('{"before":"Old","after":"New"}');
});
