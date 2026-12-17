<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\PdfReportService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('action'), function ($query) use ($request) {
                $query->where('action', $request->input('action'));
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->where('created_at', '>=', $request->input('date_from'));
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->where('created_at', '<=', $request->input('date_to'));
            })
            ->latest('id')
            ->get();

        $actions = ActivityLog::distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.activity-logs.index', compact(
            'logs',
            'actions'
        ));
    }

    public function export(Request $request, PdfReportService $pdfReportService): Response|StreamedResponse
    {
        app(ActivityLogger::class)->log(
            'activity_logs.exported',
            'Administrator exported activity logs.'
        );

        if ($request->string('format')->toString() === 'pdf') {
            $logs = ActivityLog::with('user')
                ->when($request->filled('action'), fn ($query) => $query->where('action', $request->input('action')))
                ->when($request->filled('date_from'), fn ($query) => $query->where('created_at', '>=', $request->input('date_from')))
                ->when($request->filled('date_to'), fn ($query) => $query->where('created_at', '<=', $request->input('date_to')))
                ->latest('id')
                ->get();

            $tableRows = $logs->map(function (ActivityLog $log) {
                $accountId = $log->user?->role === 'teacher'
                    ? ($log->user?->teacher_id ?? '—')
                    : ($log->user?->role === 'student' ? ($log->user?->student_id ?? '—') : '—');

                return [
                    (string) $log->id,
                    $log->created_at?->format('M d, Y h:i A') ?? '—',
                    trim(($log->user?->fname ?? '').' '.($log->user?->lname ?? '')) ?: 'System',
                    $accountId,
                    str_replace('.', ' / ', $log->action),
                    $log->description,
                ];
            })->all();

            return $pdfReportService->renderTable(
                'System Activity Logs',
                'Recorded administrator and system activities',
                ['Log ID', 'Date & Time', 'User', 'Account ID', 'Action', 'Description'],
                $tableRows,
                'activity-logs-'.now()->format('Ymd-His')
            );
        }

        return $this->exportCsv($request);
    }

    protected function exportCsv(Request $request): StreamedResponse
    {
        return response()->streamDownload(function () use ($request): void {
            $stream = fopen('php://output', 'w');

            fputcsv($stream, [
                'Log ID',
                'Date and Time',
                'User',
                'Account ID',
                'Email',
                'Action',
                'Description',
                'Properties',
            ]);

            ActivityLog::with('user')
                ->when($request->filled('action'), function ($query) use ($request): void {
                    $query->where('action', $request->input('action'));
                })
                ->when($request->filled('date_from'), function ($query) use ($request): void {
                    $query->where('created_at', '>=', $request->input('date_from'));
                })
                ->when($request->filled('date_to'), function ($query) use ($request): void {
                    $query->where('created_at', '<=', $request->input('date_to'));
                })
                ->orderBy('id')
                ->chunk(500, function ($logs) use ($stream): void {
                    foreach ($logs as $log) {
                        $accountId = $log->user?->role === 'teacher'
                            ? ($log->user?->teacher_id ?? '')
                            : ($log->user?->student_id ?? '');

                        fputcsv($stream, [
                            $log->id,
                            $log->created_at,
                            trim(($log->user?->fname ?? '').' '.($log->user?->lname ?? '')),
                            $accountId,
                            $log->user?->email,
                            $log->action,
                            $log->description,
                            $log->properties ? json_encode($log->properties) : '',
                        ]);
                    }
                });

            fclose($stream);
        }, 'activity-logs-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
