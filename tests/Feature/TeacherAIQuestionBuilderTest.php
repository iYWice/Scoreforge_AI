<?php

use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionGenerationSession;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

function createAiQuestionBuilderTestExam(User $teacher, int $totalItems = 2): Exam
{
    $class = SchoolClass::create([
        'name' => 'AI Builder Test Class',
        'created_by' => $teacher->id,
    ]);
    $subject = Subject::create(['name' => 'AI Builder Test Subject']);

    return Exam::create([
        'title' => 'AI Builder Test Exam',
        'exam_code' => 'AIQB'.fake()->unique()->numerify('######'),
        'subject_id' => $subject->id,
        'class_id' => $class->id,
        'total_items' => $totalItems,
        'created_by' => $teacher->id,
        'status' => 'draft',
        'duration' => 60,
        'passing_score' => 1,
    ]);
}

function createAiQuestionBuilderTestSession(User $teacher, Exam $exam): QuestionGenerationSession
{
    return QuestionGenerationSession::create([
        'user_id' => $teacher->id,
        'exam_id' => $exam->id,
        'source_name' => 'lesson.pdf',
        'purpose' => 'exam',
        'question_count' => 1,
        'question_types' => ['multiple_choice'],
        'generated_questions' => [[
            'question_type' => 'multiple_choice',
            'question_text' => 'Which number is even?',
            'correct_answer' => 'Four',
            'points' => 1,
            'options' => ['Three', 'Four', 'Five', 'Seven'],
        ]],
        'status' => 'draft',
    ]);
}

it('allows generating more questions than the exam currently has slots for', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $exam = createAiQuestionBuilderTestExam($teacher, totalItems: 4);

    foreach (range(1, 2) as $number) {
        Question::create([
            'exam_id' => $exam->id,
            'question_type' => 'identification',
            'question_text' => "Existing question {$number}",
            'correct_answer' => 'Answer',
            'points' => 1,
        ]);
    }

    $this->actingAs($teacher)
        ->get(route('teacher.ai-questions.create', $exam))
        ->assertSuccessful()
        ->assertViewHas('remainingQuestionSlots', 2)
        ->assertSee('max="50"', false)
        ->assertSee('value="10"', false)
        ->assertSee('2 question slots currently remain. Adding more questions will expand the exam and recalculate its passing score to 75%.');
});

it('adds a selected generated question and its choices to the exam', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $exam = createAiQuestionBuilderTestExam($teacher);
    $session = createAiQuestionBuilderTestSession($teacher, $exam);

    $this->actingAs($teacher)
        ->post(route('teacher.ai-questions.commit', [$exam, $session]), [
            'selected_questions' => [0],
        ])
        ->assertRedirect(route('teacher.exams.questions', $exam));

    $question = Question::query()->where('exam_id', $exam->id)->firstOrFail();

    expect($question->question_type)->toBe('mcq')
        ->and($question->options)->toHaveCount(4)
        ->and($question->options->where('is_correct', true)->value('option_text'))->toBe('Four')
        ->and($session->fresh()->status)->toBe('used');
});

it('expands a full exam and recalculates its passing score when questions are added', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $exam = createAiQuestionBuilderTestExam($teacher, totalItems: 1);
    $session = createAiQuestionBuilderTestSession($teacher, $exam);

    Question::create([
        'exam_id' => $exam->id,
        'question_type' => 'identification',
        'question_text' => 'Existing question',
        'correct_answer' => 'Answer',
        'points' => 1,
    ]);

    $this->actingAs($teacher)
        ->get(route('teacher.ai-questions.review', [$exam, $session]))
        ->assertSuccessful()
        ->assertSee('Add selected to this exam')
        ->assertSee('0 question slots remain. Adding more will expand exam capacity and recalculate the passing score to 75%.');

    $this->actingAs($teacher)
        ->post(route('teacher.ai-questions.commit', [$exam, $session]), [
            'action' => 'use',
            'selected_questions' => [0],
        ])
        ->assertRedirect(route('teacher.exams.questions', $exam))
        ->assertSessionHas('success', '1 questions added to the examination. Exam capacity expanded to 2 questions and the passing score was adjusted to 2 (75%).');

    expect($exam->fresh()->total_items)->toBe(2)
        ->and($exam->fresh()->passing_score)->toBe(2)
        ->and($exam->questions()->count())->toBe(2)
        ->and($session->fresh()->status)->toBe('used');
});

it('saves selected generated questions to the question bank', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $exam = createAiQuestionBuilderTestExam($teacher);
    $session = createAiQuestionBuilderTestSession($teacher, $exam);
    $reviewUrl = route('teacher.ai-questions.review', [$exam, $session]);

    $this->actingAs($teacher)
        ->get($reviewUrl)
        ->assertSuccessful()
        ->assertSee('formaction="'.route('teacher.ai-questions.save', [$exam, $session]).'"', false)
        ->assertSee('value="use"', false);

    $this->actingAs($teacher)
        ->from($reviewUrl)
        ->post(route('teacher.ai-questions.save', [$exam, $session]), [
            'selected_questions' => [0],
        ])
        ->assertRedirect($reviewUrl)
        ->assertSessionHas('success', 'Selected questions were saved to your question bank.');

    $this->get($reviewUrl)
        ->assertSuccessful()
        ->assertSee('Selected questions were saved to your question bank.');

    expect(QuestionGenerationSession::query()
        ->where('purpose', 'question_bank')
        ->where('status', 'saved')
        ->where('user_id', $teacher->id)
        ->count())->toBe(1)
        ->and($exam->questions()->count())->toBe(0)
        ->and($session->fresh()->status)->toBe('draft');
});
