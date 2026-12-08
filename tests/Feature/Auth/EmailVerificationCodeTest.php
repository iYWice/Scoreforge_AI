<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('sends and verifies a 6-digit email code', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post(route('verification.code.send'))
        ->assertRedirect()
        ->assertSessionHas('status', 'verification-code-sent');

    $code = '123456';
    $user->forceFill([
        'email_verification_code_hash' => Hash::make($code),
        'email_verification_expires_at' => now()->addMinutes(10),
    ])->save();

    $this->actingAs($user)
        ->post(route('verification.code.verify'), ['code' => $code])
        ->assertRedirect(route('verification.code.form'))
        ->assertSessionHas('status', 'email-verified-successfully');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('rejects an expired verification code', function () {
    $user = User::factory()->unverified()->create();

    $user->forceFill([
        'email_verification_code_hash' => Hash::make('123456'),
        'email_verification_expires_at' => now()->subMinute(),
    ])->save();

    $this->actingAs($user)
        ->from(route('verification.code.form'))
        ->post(route('verification.code.verify'), ['code' => '123456'])
        ->assertRedirect(route('verification.code.form'))
        ->assertSessionHasErrors('code');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});
