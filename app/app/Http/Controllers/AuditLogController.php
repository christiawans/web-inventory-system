<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request);
        $logs = $query->paginate(20)->withQueryString();

        $users = User::orderBy('name')->get();
        $modules = AuditLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('audit-logs.index', compact('logs', 'users', 'modules', 'actions'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $logs = $this->filteredQuery($request)->get();
        $filename = 'audit-logs-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Waktu', 'Pengguna', 'Modul', 'Aksi', 'Record ID', 'IP Address', 'Nilai Lama', 'Nilai Baru']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at?->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'System',
                    $log->module,
                    $log->action,
                    $log->record_id ?? '-',
                    $log->ip_address ?? '-',
                    $log->old_values ? json_encode($log->old_values, JSON_UNESCAPED_UNICODE) : '-',
                    $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filteredQuery(Request $request)
    {
        $query = AuditLog::with('user');

        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($userId = $request->input('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query->orderByDesc('id');
    }
}
