<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\PdfReportService;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::query()
            ->with(['teacher', 'subject', 'class'])
            ->withCount(['questions', 'attempts'])
            ->when(
                in_array($request->input('status'), ['draft', 'published', 'closed'], true),
                fn ($query) => $query->where('status', $request->input('status'))
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $offerings = ClassSubject::query()
            ->with(['schoolClass', 'subject', 'teacher'])
            ->whereHas('teacher', fn ($query) => $query->where('role', 'teacher'))
            ->orderBy('edp_code')
            ->get();

        return view('admin.exams.index', compact('exams', 'offerings'));
    }

    public function show(Exam $exam)
    {
        $exam->load(['teacher', 'subject', 'class']);
        $exam->loadCount(['questions', 'attempts']);

        $questions = $exam->questions()
            ->with('options')
            ->get();

        return view('admin.exams.show', compact('exam', 'questions'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $this->validatedExamData($request);

        DB::transaction(function () use ($request, $data, $logger) {
            $data = array_merge($data, $this->offeringFields($data['class_subject_id']));
            $data['randomize_questions'] = $request->boolean('randomize_questions');

            do {
                $examCode = strtoupper(Str::random(8));
            } while (Exam::where('exam_code', $examCode)->exists());

            $data['exam_code'] = $examCode;

            $exam = Exam::create($data);

            $logger->log(
                'exam.created',
                'Administrator created an examination.',
                $exam,
                [
                    'class_subject_id' => $exam->class_subject_id,
                    'randomize_questions' => (bool) $exam->randomize_questions,
                    'opens_at' => $exam->opens_at?->toIso8601String(),
                    'closes_at' => $exam->closes_at?->toIso8601String(),
                ]
            );
        });

        return back()->with('success', 'Examination created successfully.');
    }

    public function update(
        Request $request,
        Exam $exam,
        ActivityLogger $logger
    ): RedirectResponse {
        DB::transaction(function () use ($request, $exam, $logger) {
            $exam = Exam::query()
                ->whereKey($exam->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $hasAttempts = $exam->attempts()->exists();

            // Older exams can have attempts but no recorded offering.
            $lockedLegacyExam = $hasAttempts && $exam->class_subject_id === null;
            $data = $this->validatedExamData($request, $lockedLegacyExam);

            if ($hasAttempts) {
                $submittedId = $data['class_subject_id'] ?? null;
                $currentId = $exam->class_subject_id;

                if ((string) $submittedId !== (string) $currentId) {
                    throw ValidationException::withMessages([
                        'class_subject_id' => 'The subject offering cannot be changed after a student has started an attempt.',
                    ]);
                }

                // Preserve the recorded teacher, subject, and class for this exam.
                unset($data['class_subject_id']);
            } else {
                $data = array_merge(
                    $data,
                    $this->offeringFields($data['class_subject_id'])
                );
            }

            // This admin form has no randomization control.
            // Preserve the existing setting when the field is absent.
            if ($request->has('randomize_questions')) {
                $data['randomize_questions'] = $request->boolean('randomize_questions');
            }

            $exam->update($data);

            $logger->log(
                'exam.updated',
                'Administrator updated an examination.',
                $exam,
                [
                    'class_subject_id' => $exam->class_subject_id,
                    'randomize_questions' => (bool) $exam->randomize_questions,
                    'opens_at' => $exam->opens_at?->toIso8601String(),
                    'closes_at' => $exam->closes_at?->toIso8601String(),
                    'status' => $exam->status,
                ]
            );
        });

        return back()->with('success', 'Examination updated successfully.');
    }

    public function destroy(Exam $exam, ActivityLogger $logger): RedirectResponse
    {
        if ($exam->attempts()->exists()) {
            return back()->withErrors([
                'exam' => 'Examination cannot be deleted while it has student attempts.',
            ]);
        }

        $logger->log(
            'exam.deleted',
            'Administrator deleted examination: '.$exam->title
        );

        $exam->delete();

        return back()->with('success', 'Examination deleted successfully.');
    }

    public function export(Request $request, PdfReportService $pdfReportService): Response
    {
        $status = in_array($request->input('status'), ['draft', 'published', 'closed'], true)
            ? $request->input('status')
            : null;

        $exams = Exam::query()
            ->with(['teacher', 'subject', 'class'])
            ->withCount(['questions', 'attempts'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        $tableRows = $exams->map(fn (Exam $exam) => [
            $exam->title,
            trim(($exam->teacher?->fname ?? '').' '.($exam->teacher?->lname ?? '')) ?: 'Unassigned',
            trim(($exam->class?->name ?? 'Unassigned').' / '.($exam->subject?->name ?? 'Unassigned'), ' /'),
            (string) $exam->questions_count,
            (string) $exam->attempts_count,
            ucfirst($exam->status),
        ])->all();

        app(ActivityLogger::class)->log('report.exams_exported', 'Administrator exported the examination records.');

        return $pdfReportService->renderTable(
            'Examination Management Report',
            'All examination records and publication statuses',
            ['Examination', 'Teacher', 'Class / Subject', 'Questions', 'Attempts', 'Status'],
            $tableRows,
            'examinations-'.now()->format('Ymd-His')
        );
    }

    private function validatedExamData(
        Request $request,
        bool $allowEmptyOffering = false
    ): array {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'class_subject_id' => [
                $allowEmptyOffering ? 'nullable' : 'required',
                'integer',
                'min:1',
            ],
            'total_items' => ['required', 'integer', 'min:1'],
            'duration' => ['required', 'integer', 'min:1'],
            'passing_score' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:draft,published,closed'],
            'randomize_questions' => ['sometimes', 'boolean'],
        ], [
            'class_subject_id.required' => 'Select a subject offering.',
        ]);
    }

    private function offeringFields(int $offeringId): array
    {
        $offering = ClassSubject::query()
            ->whereKey($offeringId)
            ->whereHas('teacher', fn ($query) => $query->where('role', 'teacher'))
            ->lockForUpdate()
            ->first();

        if ($offering === null) {
            throw ValidationException::withMessages([
                'class_subject_id' => 'This offering is unavailable or has no assigned teacher. Select another offering.',
            ]);
        }

        return [
            'class_subject_id' => $offering->id,
            'subject_id' => $offering->subject_id,
            'class_id' => $offering->class_id,
            'created_by' => $offering->teacher_id,
        ];
    }
}
