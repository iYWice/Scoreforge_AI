<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title',
        'exam_code',
        'subject_id',
        'class_id',
        'exam_code',
        'time_limit',
        'total_items',
        'created_by',
        'created_at',
        'status',
        'duration',
        'passing_score',
        'opens_at',
        'closes_at',
        'randomize_questions',
        'class_subject_id',
    ];

    protected $attributes = [
        'randomize_questions' => true,
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'randomize_questions' => 'boolean',
        ];
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'exam_id');
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }

    public function aiInsights()
    {
        return $this->hasMany(AiInsight::class);
    }

    public function scopeAvailableToStudent(Builder $query, User $student): Builder
    {
        return $query->whereHas('offering.students', function (Builder $students) use ($student) {
            $students->whereKey($student->getKey());
        });
    }

    public function isAvailableToStudent(User $student): bool
    {
        return static::query()
            ->whereKey($this->getKey())
            ->availableToStudent($student)
            ->exists();
    }

    public function isWithinAvailabilityWindow(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if ($this->opens_at !== null && now()->lt($this->opens_at)) {
            return false;
        }

        if ($this->closes_at !== null && now()->gte($this->closes_at)) {
            return false;
        }

        return true;
    }

    public function availabilityMessage(): string
    {
        if ($this->status !== 'published') {
            return 'This exam is not published.';
        }

        if ($this->opens_at !== null && now()->lt($this->opens_at)) {
            return 'This exam opens at '.$this->opens_at->format('F j, Y \\a\\t g:i A').' (Philippine Time).';
        }

        if ($this->closes_at !== null && now()->gte($this->closes_at)) {
            return 'This exam deadline passed at '.$this->closes_at->format('F j, Y \\a\\t g:i A').' (Philippine Time).';
        }

        return 'This exam is open.';
    }

    public function effectiveDeadline($startedAt): Carbon
    {
        $durationDeadline = Carbon::parse($startedAt)
            ->addMinutes((int) $this->duration);

        if ($this->closes_at === null) {
            return $durationDeadline;
        }

        return $durationDeadline->lt($this->closes_at)
            ? $durationDeadline
            : $this->closes_at->copy();
    }

    public function closeIfExpired(): bool
    {
        if (
            $this->status === 'published' &&
            $this->closes_at !== null &&
            now()->gte($this->closes_at)
        ) {
            $this->update(['status' => 'closed']);

            return true;
        }

        return false;
    }

    public static function closeExpiredForTeacher(User $teacher): void
    {
        static::query()
            ->where('created_by', $teacher->getKey())
            ->where('status', 'published')
            ->whereNotNull('closes_at')
            ->where('closes_at', '<=', now())
            ->update(['status' => 'closed']);
    }

    public function offering()
    {
        return $this->belongsTo(ClassSubject::class, 'class_subject_id');
    }

    public function publishWhenComplete(): bool
{
    if ($this->status !== 'draft' || $this->class_subject_id === null) {
        return false;
    }

    if ($this->closes_at !== null && now()->gte($this->closes_at)) {
        return false;
    }

    $requiredItems = (int) $this->total_items;

    if ($requiredItems < 1 || $this->questions()->count() !== $requiredItems) {
        return false;
    }

    $this->update(['status' => 'published']);

    app(\App\Services\ActivityLogger::class)->log(
        'exam.published',
        'Exam published automatically after all required questions were saved.',
        $this,
        [
            'class_subject_id' => $this->class_subject_id,
            'total_items' => $requiredItems,
        ]
    );

    return true;
}
}
