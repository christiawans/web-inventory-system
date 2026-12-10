<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SystemSettingController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }

    public function index(): View
    {
        $setting = SystemSetting::firstOrCreate([], [
            'org_name' => 'Gudang Bahan Baku F&B Nusantara',
            'low_stock_alert_enabled' => true,
            'expired_warning_days' => 7,
            'session_timeout_minutes' => 120,
        ]);

        $backups = collect(Storage::disk('local')->files('backups'))
            ->map(fn ($path) => [
                'name' => basename($path),
                'path' => $path,
                'size' => Storage::disk('local')->size($path),
                'last_modified' => date('d/m/Y H:i', Storage::disk('local')->lastModified($path)),
            ])
            ->sortByDesc('name')
            ->values();

        return view('settings.index', compact('setting', 'backups'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'org_name' => ['required', 'string', 'max:150'],
            'org_address' => ['nullable', 'string', 'max:500'],
            'org_phone' => ['nullable', 'string', 'max:30'],
            'org_email' => ['nullable', 'email', 'max:120'],
            'low_stock_alert_enabled' => ['boolean'],
            'expired_warning_days' => ['required', 'integer', 'min:1', 'max:365'],
            'session_timeout_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
        ]);

        $setting = SystemSetting::firstOrFail();
        $oldValues = $setting->toArray();

        $setting->update([
            'org_name' => $validated['org_name'],
            'org_address' => $validated['org_address'] ?? null,
            'org_phone' => $validated['org_phone'] ?? null,
            'org_email' => $validated['org_email'] ?? null,
            'low_stock_alert_enabled' => $request->boolean('low_stock_alert_enabled'),
            'expired_warning_days' => $validated['expired_warning_days'],
            'session_timeout_minutes' => $validated['session_timeout_minutes'],
        ]);

        $this->auditLog->record('update', 'system_settings', $setting->id, $oldValues, $setting->fresh()->toArray());

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function backup(): BinaryFileResponse
    {
        $tables = [
            'users', 'categories', 'units', 'suppliers', 'locations', 'items',
            'item_batches', 'stock_ins', 'stock_in_items', 'stock_outs', 'stock_out_items',
            'stock_movements', 'stock_opnames', 'stock_opname_items', 'notifications',
            'system_settings', 'audit_logs',
        ];

        $payload = [
            'generated_at' => now()->toIso8601String(),
            'app' => config('app.name'),
            'tables' => [],
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $payload['tables'][$table] = DB::table($table)->get()->toArray();
            }
        }

        $filename = 'backup-fnb-inventory-' . now()->format('Ymd-His') . '.json';
        $relativePath = 'backups/' . $filename;

        Storage::disk('local')->put($relativePath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->auditLog->record('backup', 'system_settings', null, null, ['filename' => $filename]);

        return response()->download(Storage::disk('local')->path($relativePath), $filename);
    }
}
