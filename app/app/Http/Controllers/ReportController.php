<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockIn;
use App\Models\StockMovement;
use App\Models\StockOut;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->input('type', 'stock');
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $locationId = $request->input('location_id');
        $categoryId = $request->input('category_id');

        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();
        $categories = Category::orderBy('name')->get();
        $warningDays = (int) (SystemSetting::query()->value('expired_warning_days') ?? 7);

        $rows = $this->queryReportData($type, $dateFrom, $dateTo, $locationId, $categoryId, $warningDays);

        return view('reports.index', compact(
            'type',
            'dateFrom',
            'dateTo',
            'locationId',
            'categoryId',
            'locations',
            'categories',
            'warningDays',
            'rows'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $type = $request->input('type', 'stock');
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $locationId = $request->input('location_id');
        $categoryId = $request->input('category_id');
        $warningDays = (int) (SystemSetting::query()->value('expired_warning_days') ?? 7);

        $rows = $this->queryReportData($type, $dateFrom, $dateTo, $locationId, $categoryId, $warningDays);
        $filename = "laporan-{$type}-" . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($type, $rows) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'stock') {
                fputcsv($handle, ['SKU', 'Nama Bahan', 'Kategori', 'Lokasi Default', 'Stok Saat Ini', 'Stok Minimum', 'Satuan']);
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->sku,
                        $row->name,
                        $row->category?->name ?? '-',
                        $row->defaultLocation?->code ?? '-',
                        $row->current_stock,
                        $row->min_stock,
                        $row->unit?->symbol ?? '-',
                    ]);
                }
            } elseif ($type === 'movements') {
                fputcsv($handle, ['Waktu', 'Referensi', 'Tipe', 'Bahan Baku', 'Lokasi', 'Sebelum', 'Perubahan', 'Sesudah', 'Pelaku']);
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->created_at?->format('Y-m-d H:i'),
                        $row->reference_code,
                        $row->movement_type,
                        $row->item?->name ?? '-',
                        $row->location?->code ?? '-',
                        $row->qty_before,
                        $row->qty_change,
                        $row->qty_after,
                        $row->creator?->name ?? '-',
                    ]);
                }
            } elseif ($type === 'expiring') {
                fputcsv($handle, ['SKU', 'Bahan Baku', 'Batch', 'Lokasi', 'Tgl Kedaluwarsa', 'Sisa Stok', 'Satuan']);
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->item?->sku ?? '-',
                        $row->item?->name ?? '-',
                        $row->batch_code,
                        $row->location?->code ?? '-',
                        $row->expired_date?->format('Y-m-d') ?? '-',
                        $row->remaining_qty,
                        $row->item?->unit?->symbol ?? '-',
                    ]);
                }
            } elseif ($type === 'stock_in') {
                fputcsv($handle, ['No Referensi', 'Tanggal', 'Supplier', 'Petugas', 'Jumlah Item', 'Catatan']);
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->reference_number,
                        $row->transaction_date?->format('Y-m-d'),
                        $row->supplier?->name ?? '-',
                        $row->user?->name ?? '-',
                        $row->items_count,
                        $row->notes ?? '-',
                    ]);
                }
            } else {
                fputcsv($handle, ['No Referensi', 'Tanggal', 'Tujuan', 'Status', 'Pemohon', 'Disetujui Oleh', 'Jumlah Item']);
                foreach ($rows as $row) {
                    fputcsv($handle, [
                        $row->reference_number,
                        $row->request_date?->format('Y-m-d'),
                        $row->destination,
                        $row->status,
                        $row->requester?->name ?? '-',
                        $row->approver?->name ?? '-',
                        $row->items_count,
                    ]);
                }
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function queryReportData(string $type, string $dateFrom, string $dateTo, ?string $locationId, ?string $categoryId, int $warningDays)
    {
        return match ($type) {
            'movements' => StockMovement::with(['item.unit', 'location', 'creator'])
                ->whereDate('created_at', '>=', $dateFrom)
                ->whereDate('created_at', '<=', $dateTo)
                ->when($locationId, fn ($q) => $q->where('location_id', $locationId))
                ->when($categoryId, fn ($q) => $q->whereHas('item', fn ($iq) => $iq->where('category_id', $categoryId)))
                ->orderByDesc('id')
                ->get(),

            'expiring' => ItemBatch::with(['item.unit', 'item.category', 'location'])
                ->where('remaining_qty', '>', 0)
                ->whereNotNull('expired_date')
                ->whereDate('expired_date', '<=', now()->addDays($warningDays)->toDateString())
                ->when($locationId, fn ($q) => $q->where('location_id', $locationId))
                ->when($categoryId, fn ($q) => $q->whereHas('item', fn ($iq) => $iq->where('category_id', $categoryId)))
                ->orderBy('expired_date')
                ->get(),

            'stock_in' => StockIn::with(['supplier', 'user'])
                ->withCount('items')
                ->whereDate('transaction_date', '>=', $dateFrom)
                ->whereDate('transaction_date', '<=', $dateTo)
                ->orderByDesc('transaction_date')
                ->get(),

            'stock_out' => StockOut::with(['requester', 'approver'])
                ->withCount('items')
                ->whereDate('request_date', '>=', $dateFrom)
                ->whereDate('request_date', '<=', $dateTo)
                ->orderByDesc('request_date')
                ->get(),

            default => Item::with(['category', 'unit', 'defaultLocation'])
                ->where('is_active', true)
                ->when($locationId, fn ($q) => $q->where('default_location_id', $locationId))
                ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
                ->orderBy('name')
                ->get(),
        };
    }
}
