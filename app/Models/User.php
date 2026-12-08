<?php

namespace App\Models;

use App\Notifications\EmailVerificationCodeNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

#[Fillable([
    'name',
    'fname',
    'lname',
    'email',
    'password',
    'role',
    'student_id',
    'teacher_id',
    'department_id',
    'year_level',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public function examsCreated()
    {
        return $this->hasMany(Exam::class, 'created_by');
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class, 'student_id');
    }

    public function analytics()
    {
        return $this->hasOne(StudentAnalytics::class, 'student_id');
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class, 'student_id');
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'student_id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function academicReadiness()
    {
        return $this->hasOne(
            AcademicReadiness::class,
            'student_id'
        );
    }

    public function createdClasses()
    {
        return $this->hasMany(
            SchoolClass::class,
            'created_by'
        );
    }

    public function enrolledClasses()
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'class_enrollments',
            'student_id',
            'class_id'
        )->withPivot('joined_at')
            ->withTimestamps();
    }

    public function teachingSubjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_teacher', 'teacher_id', 'subject_id')
            ->withTimestamps();
    }

    public function sendEmailVerificationNotification(): void
    {
        if ($this->hasVerifiedEmail()) {
            return;
        }

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'email_verification_code_hash' => Hash::make($code),
            'email_verification_expires_at' => now()->addMinutes(15),
        ])->saveQuietly();

        $this->notify(new EmailVerificationCodeNotification($code));
    }
}
