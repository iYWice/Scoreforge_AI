<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogger;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\StreamedResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $classes = SchoolClass::query()
            ->with(['teacher', 'subject', 'classSubjects.subject'])
            ->withCount(['students', 'exams'])
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', Carbon::parse($date)->startOfMinute()))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', Carbon::parse($date)->endOfMinute()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $subjects = Subject::orderBy('name')->get();
        $teachers = User::where('role', 'teacher')->orderBy('fname')->get();

        return view('admin.classes.index', compact('classes', 'subjects', 'teachers'));
    }

    public function show(SchoolClass $class)
    {
        $class->load(['teacher', 'subject']);

        $students = $class->students()
            ->orderBy('lname')
            ->paginate(15);

        $exams = $class->exams()
            ->withCount('attempts')
            ->latest()
            ->get();

        return view('admin.classes.show', compact(
            'class',
            'students',
            'exams'
        ));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'created_by' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        $data['class_code'] = SchoolClass::generateClassCode();
        $class = SchoolClass::create($data);

        $logger->log('class.created', 'Administrator created a class.', $class);

        return back()->with('success', 'Class created successfully.');
    }

    public function update(Request $request, SchoolClass $class, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'created_by' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'teacher'),
            ],
        ]);

        $class->update($data);
        $logger->log('class.updated', 'Administrator updated a class.', $class);

        return back()->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class, ActivityLogger $logger): RedirectResponse
    {
        $className = $class->name;

        if (
            $class->exams()->exists()
            || $class->students()->exists()
            || $class->subject()->exists()
            || $class->classSubjects()->exists()
        ) {
            return back()->withErrors([
                'class' => 'Class cannot be deleted while it has students, subjects, or examinations.',
            ]);
        }

        $class->delete();
        $logger->log('class.deleted', 'Administrator deleted class: '.$className);

        return back()->with('success', 'Class deleted successfully.');
    }

    public function exportAll(): Response|StreamedResponse
    {
        $classes = SchoolClass::query()
            ->with(['teacher', 'subject'])
            ->withCount(['students', 'exams'])
            ->latest()
            ->get();

        $format = request()->string('format')->toString() === 'pdf' ? 'pdf' : 'csv';
        $filename = 'classes-'.now()->format('Ymd-His');

        app(ActivityLogger::class)->log('report.classes_exported', 'Administrator exported the class list.');

        if ($format === 'pdf') {
            $html = view('reports.classes', compact('classes'))->render();
            $pdfCacheDirectory = storage_path('framework/cache/dompdf');
            File::ensureDirectoryExists($pdfCacheDirectory);

            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $options->setTempDir($pdfCacheDirectory);
            $options->setFontCache($pdfCacheDirectory);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($classes): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Class', 'Class Code', 'Subject', 'Teacher', 'Students', 'Exams', 'Created At']);

            foreach ($classes as $class) {
                fputcsv($stream, [
                    $class->name,
                    $class->class_code,
                    $class->subject?->name ?? 'Unassigned',
                    trim(($class->teacher?->fname ?? '').' '.($class->teacher?->lname ?? '')) ?: 'Unassigned',
                    $class->students_count,
                    $class->exams_count,
                    $class->created_at?->format('Y-m-d h:i A'),
                ]);
            }

            fclose($stream);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function export(SchoolClass $class): Response|StreamedResponse
    {
        $class->load([
            'teacher',
            'subject',
            'students',
            'exams.attempts',
        ]);

        $attempts = $class->exams
            ->flatMap(fn ($exam) => $exam->attempts->where('status', 'completed')->map(function ($attempt) use ($exam) {
                $attempt->setRelation('exam', $exam);

                return $attempt;
            }))
            ->sortByDesc('submitted_at')
            ->values();

        $format = request()->string('format')->toString() === 'pdf' ? 'pdf' : 'csv';
        $filename = 'class-'.$class->class_code.'-'.now()->format('Ymd-His');

        app(ActivityLogger::class)->log('report.class_exported', 'Administrator exported a class report.', $class);

        if ($format === 'pdf') {
            $html = view('reports.class', compact('class', 'attempts'))->render();
            $pdfCacheDirectory = storage_path('framework/cache/dompdf');
            File::ensureDirectoryExists($pdfCacheDirectory);

            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $options->setTempDir($pdfCacheDirectory);
            $options->setFontCache($pdfCacheDirectory);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$filename.'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($class, $attempts): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Class', $class->name]);
            fputcsv($stream, ['Class Code', $class->class_code]);
            fputcsv($stream, ['Subject', $class->subject?->name ?? 'Unassigned']);
            fputcsv($stream, ['Teacher', trim(($class->teacher?->fname ?? '').' '.($class->teacher?->lname ?? '')) ?: 'Unassigned']);
            fputcsv($stream, ['Generated At', now()->format('Y-m-d h:i A')]);
            fputcsv($stream, []);
            fputcsv($stream, ['Student', 'Account ID', 'Email', 'Exam', 'Score', 'Total', 'Percentage', 'Status', 'Submitted At']);

            foreach ($attempts as $attempt) {
                $student = $attempt->student;
                $percentage = ($attempt->total_score ?? 0) > 0
                    ? round((($attempt->score ?? 0) / $attempt->total_score) * 100, 2)
                    : 0;

                fputcsv($stream, [
                    trim(($student?->fname ?? '').' '.($student?->lname ?? '')) ?: 'Unknown Student',
                    $student?->student_id ?? '',
                    $student?->email ?? '',
                    $attempt->exam?->title ?? 'Unknown Exam',
                    $attempt->score,
                    $attempt->total_score,
                    $percentage,
                    ($attempt->score ?? 0) >= ($attempt->exam?->passing_score ?? PHP_INT_MAX) ? 'Passed' : 'Failed',
                    $attempt->submitted_at,
                ]);
            }

            fclose($stream);
        }, $filename.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
