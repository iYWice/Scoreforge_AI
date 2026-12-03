<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\SchoolClass;
use App\Models\User;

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
        return response()->streamDownload(function (): void {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['Metric', 'Value']);
            fputcsv($stream, ['Users', User::count()]);
            fputcsv($stream, ['Teachers', User::where('role', 'teacher')->count()]);
            fputcsv($stream, ['Students', User::where('role', 'student')->count()]);
            fputcsv($stream, ['Classes', SchoolClass::count()]);
            fputcsv($stream, ['Examinations', Exam::count()]);
            fputcsv($stream, ['Exam Attempts', ExamAttempt::count()]);
            fclose($stream);
        }, 'admin-system-summary-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
