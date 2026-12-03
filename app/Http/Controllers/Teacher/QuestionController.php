<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionGenerationSession;
use App\Models\QuestionOption;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function edit(Question $question)
    {
        $question->load('exam', 'options');

        $this->authorizeExam($question->exam);
        $exam = $question->exam;

        return view(
            'teacher.questions.edit',
            compact('question')
        );
    }

    private function authorizeExam(Exam $exam): void
    {
        if ($exam->created_by !== auth()->id()) {
            abort(403, 'You are not authorized to manage this exam.');
        }
    }

    public function update(Request $request, Question $question)
    {
        $question->load('exam', 'options');

        $this->authorizeExam($question->exam);

        $rules = [
            'question_text' => 'required|string|max:1000',
            'topic' => 'nullable|string|max:255',
            'correct_answer' => 'required|string|max:500',
            'points' => 'required|integer|min:1|max:100',
        ];

        if ($question->question_type === 'mcq') {
            $rules = array_merge($rules, [
                'choice_a' => 'required|string|max:500',
                'choice_b' => 'required|string|max:500',
                'choice_c' => 'required|string|max:500',
                'choice_d' => 'required|string|max:500',
            ]);
        }

        $validated = $request->validate($rules);

        $question->update([
            'question_text' => $validated['question_text'],
            'topic' => $validated['topic'] ?? null,
            'correct_answer' => $validated['correct_answer'],
            'points' => $validated['points'],
        ]);

        if ($question->question_type === 'mcq') {

            $texts = [
                $request->choice_a,
                $request->choice_b,
                $request->choice_c,
                $request->choice_d,
            ];

            foreach ($question->options as $index => $option) {

                if (! isset($texts[$index])) {
                    continue;
                }

                $option->update([
                    'option_text' => $texts[$index],
                    'is_correct' => $request->correct_answer === $texts[$index],
                ]);
            }
        }
        app(ActivityLogger::class)->log(
            'question.updated',
            'Teacher edited an examination question.',
            $question
        );

        return back()->with(
            'success',
            'Question updated successfully.'
        );
    }

    public function destroy(Question $question)
    {
        $question->load('exam');

        $this->authorizeExam($question->exam);
        app(ActivityLogger::class)->log(
            'question.deleted',
            'Teacher deleted an examination question.',
            $question
        );
        $question->delete();

        return back()->with(
            'success',
            'Question deleted successfully.'
        );
    }

    public function index(Exam $exam)
    {
        $this->authorizeExam($exam);

        $questions = $exam->questions()
            ->with('options')
            ->latest()
            ->get();

        $totalQuestions = $questions->count();
        $totalPoints = $questions->sum('points');

        $savedQuestionSets = QuestionGenerationSession::query()
            ->where('user_id', auth()->id())
            ->where('purpose', 'question_bank')
            ->where('status', 'saved')
            ->latest()
            ->get();

        return view(
            'teacher.questions.index',
            compact(
                'exam',
                'questions',
                'totalQuestions',
                'totalPoints',
                'savedQuestionSets'
            )
        );
    }

    public function create(Exam $exam)
    {
        $this->authorizeExam($exam);

        return view(
            'teacher.questions.create',
            compact('exam')
        );
    }

    public function store(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);

        $rules = [
            'question_type' => 'required|in:mcq,tf,identification',
            'question_text' => 'required|string|max:1000',
            'topic' => 'nullable|string|max:255',
            'points' => 'required|integer|min:1|max:100',
        ];

        if ($request->question_type === 'mcq') {

            $rules['options'] = 'required|array|size:4';
            $rules['options.*'] = 'required|string|max:500';
            $rules['correct_option'] = 'required|integer|between:0,3';
        } elseif ($request->question_type === 'tf') {

            $rules['correct_answer'] = 'required|in:True,False';
        } elseif ($request->question_type === 'identification') {

            $rules['identification_answer'] = 'required|string|max:500';
        }

        $validated = $request->validate($rules);

        /*
    |--------------------------------------------------------------------------
    | Determine correct answer
    |--------------------------------------------------------------------------
    */

        if ($validated['question_type'] === 'mcq') {

            $correctAnswer =
                $validated['options'][$validated['correct_option']];
        } elseif ($validated['question_type'] === 'tf') {

            $correctAnswer =
                $validated['correct_answer'];
        } else {

            $correctAnswer =
                $validated['identification_answer'];
        }

        /*
    |--------------------------------------------------------------------------
    | Save Question
    |--------------------------------------------------------------------------
    */

        $published = DB::transaction(function () use ($exam, $validated, $correctAnswer) {
            $lockedExam = Exam::query()
                ->lockForUpdate()
                ->findOrFail($exam->id);

            if ($lockedExam->questions()->count() >= (int) $lockedExam->total_items) {
                throw ValidationException::withMessages([
                    'question_text' => 'This exam already has its required number of questions.',
                ]);
            }

            $question = Question::create([
                'exam_id' => $lockedExam->id,
                'question_type' => $validated['question_type'],
                'question_text' => $validated['question_text'],
                'topic' => $validated['topic'] ?? null,
                'correct_answer' => $correctAnswer,
                'points' => $validated['points'],
            ]);

            if ($validated['question_type'] === 'mcq') {
                foreach ($validated['options'] as $index => $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $option,
                        'is_correct' => (int) $index === (int) $validated['correct_option'],
                    ]);
                }
            }

            app(ActivityLogger::class)->log(
                'question.created',
                'Teacher added a question to an examination.',
                $question,
                [
                    'exam_id' => $lockedExam->id,
                    'question_type' => $question->question_type,
                ]
            );

            return $lockedExam->publishWhenComplete();
        });

        return redirect()
            ->route('teacher.exams.questions', $exam->id)
            ->with('success', $published
                ? 'Final question saved. The exam is now published and student offering lists are refreshed.'
                : 'Question added successfully.');
    }
}
