<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

it('exports department PDFs using the live schema without users.name', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'fname' => 'Sample',
        'lname' => 'Instructor',
        'teacher_id' => 'DEMO-TCH-001',
    ]);
    $departmentId = DB::table('departments')->insertGetId([
        'code' => 'PDF',
        'name' => 'PDF Export Department',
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

    Schema::table('users', function ($table): void {
        $table->dropColumn('name');
    });

    $response = $this->actingAs($admin)
        ->get(route('admin.department-directory.export', [
            'departmentId' => $departmentId,
            'format' => 'pdf',
        ]))
        ->assertSuccessful()
        ->assertHeader('content-type', 'application/pdf');

    expect($response->getContent())
        ->toStartWith('%PDF-');

    expect(strlen($response->getContent()))->toBeGreaterThan(1000);
});
