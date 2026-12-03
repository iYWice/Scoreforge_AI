<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\User;
use Dompdf\Dompdf;
use Dompdf\Options;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'students' => User::where('role', 'student')->count(),
            'classes' => SchoolClass::count(),
            'exams' => Exam::count(),
            'attempts' => ExamAttempt::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();

        $recentExams = Exam::with('teacher')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentExams'
        ));
    }

    public function export()
    {
        $stats = [
            'Users' => User::count(),
            'Teachers' => User::where('role', 'teacher')->count(),
            'Students' => User::where('role', 'student')->count(),
            'Classes' => SchoolClass::count(),
            'Examinations' => Exam::count(),
            'Exam Attempts' => ExamAttempt::count(),
        ];

        if (request()->string('format')->toString() === 'pdf') {
            $html = view('reports.system', compact('stats'))->render();
            $options = new Options;
            $options->set('isRemoteEnabled', false);
            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="admin-system-summary-'.now()->format('Ymd-His').'.pdf"',
            ]);
        }

        return response()->streamDownload(function () use ($stats): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Metric', 'Value']);
            foreach ($stats as $metric => $value) {
                fputcsv($stream, [$metric, $value]);
            }
            fclose($stream);
        }, 'admin-system-summary-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
