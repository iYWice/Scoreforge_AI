<?php

use Illuminate\Support\Facades\DB;

function createRegistrationDepartment(): int
{
    return (int) DB::table('departments')->insertGetId([
        'code' => 'TEST-'.str()->random(6),
        'name' => 'Test Department',
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $departmentId = createRegistrationDepartment();

    $response = $this->post('/register', [
        'fname' => 'Test',
        'lname' => 'User',
        'email' => 'test@example.com',
        'role' => 'student',
        'account_id' => '123456',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'department_id' => $departmentId,
        'year_level' => '1',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('registration shows validation errors clearly', function () {
    $response = $this->from('/')->post('/register', [
        'fname' => '',
        'lname' => '',
        'email' => 'not-an-email',
        'role' => 'student',
        'account_id' => '123456',
        'password' => 'short',
        'password_confirmation' => 'different',
        'department_id' => '',
        'year_level' => '',
    ]);

    $response->assertSessionHasErrors([
        'fname',
        'lname',
        'email',
        'password',
        'department_id',
        'year_level',
    ]);
    $this->assertGuest();
});

test('registration with valid data shows no errors', function () {
    $departmentId = createRegistrationDepartment();

    $response = $this->from('/')->post('/register', [
        'fname' => 'Valid',
        'lname' => 'User',
        'email' => 'valid@example.com',
        'role' => 'student',
        'account_id' => '654321',
        'password' => 'validpassword123',
        'password_confirmation' => 'validpassword123',
        'department_id' => $departmentId,
        'year_level' => '2',
    ]);

    $response->assertSessionHasNoErrors();
    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('registration generates a unique numeric student account ID', function () {
    $departmentId = createRegistrationDepartment();

    $response = $this->post('/register', [
        'fname' => 'Generated',
        'lname' => 'Student',
        'email' => 'generated-id@example.com',
        'role' => 'student',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'department_id' => $departmentId,
        'year_level' => '3',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();

    $user = auth()->user();
    expect($user->student_id)
        ->toStartWith('20')
        ->toMatch('/^20\\d{6}$/');
    $response->assertSessionHas('generated_account_id', $user->student_id);
});

test('registration ignores legacy account ID input', function () {
    $departmentId = createRegistrationDepartment();

    $response = $this->post('/register', [
        'fname' => 'Legacy',
        'lname' => 'User',
        'email' => 'legacy-id@example.com',
        'role' => 'student',
        'account_id' => 'ABC123',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'department_id' => $departmentId,
        'year_level' => '4',
    ]);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticated();
    expect(auth()->user()->student_id)->toStartWith('20');
});
