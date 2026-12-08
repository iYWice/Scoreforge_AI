<?php

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Services\GeminiService;
use App\Services\PerformancePredictionService;
use Illuminate\Support\Carbon;

it('keeps deterministic prediction values when Gemini responds', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create(['name' => 'Mathematics Authority Test']);
    $class = SchoolClass::create(['name' => 'Authority Test Class']);

    $examOne = Exam::create([
        'title' => 'First Attempt',
        'exam_code' => 'AUTH-FIRST',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'total_items' => 10,
        'created_by' => $teacher->id,
    ]);

    $examTwo = Exam::create([
        'title' => 'Second Attempt',
        'exam_code' => 'AUTH-SECOND',
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'total_items' => 10,
        'created_by' => $teacher->id,
    ]);

    ExamAttempt::create([
        'exam_id' => $examOne->id,
        'student_id' => $student->id,
        'score' => 5,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-12-01 10:00:00'),
    ]);

    ExamAttempt::create([
        'exam_id' => $examTwo->id,
        'student_id' => $student->id,
        'score' => 8,
        'total_score' => 10,
        'status' => 'completed',
        'submitted_at' => Carbon::parse('2026-12-02 10:00:00'),
    ]);

    $gemini = Mockery::mock(GeminiService::class);
    $gemini->shouldReceive('generate')
        ->once()
        ->andReturn(json_encode([
            'reason' => 'The recent score improved, based on the supplied examination history.',
            'predicted_score' => 99,
            'predicted_level' => 'Excellent',
            'risk_level' => 'Low',
            'confidence_level' => 'High',
        ]));

    $prediction = app()->make(PerformancePredictionService::class, [
        'geminiService' => $gemini,
    ])->predict($student->id);

    expect((float) $prediction->predicted_score)->toBe(74.0)
        ->and($prediction->predicted_level)->toBe('Needs Improvement')
        ->and($prediction->risk_level)->toBe('Moderate')
        ->and($prediction->confidence_level)->toBe('Low')
        ->and($prediction->reason)->toContain('recent score improved');
});
