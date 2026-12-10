<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\StockIn;
use App\Models\StockMovement;
use App\Models\StockOut;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', 'month');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($period === 'week') {
            $from = now()->subDays(6)->startOfDay();
            $to = now()->endOfDay();
        } elseif ($period === 'custom' && $startDate && $endDate) {
            $from = Carbon::parse($startDate)->startOfDay();
            $to = Carbon::parse($endDate)->endOfDay();
        } else {
            $period = 'month';
            $from = now()->startOfMonth()->startOfDay();
            $to = now()->endOfDay();
        }

        $warningDays = (int) (SystemSetting::query()->value('expired_warning_days') ?? 7);

        $totalItems = Item::where('is_active', true)->count();
        $stockInCount = StockIn::whereBetween('transaction_date', [$from->toDateString(), $to->toDateString()])->count();
        $stockOutCount = StockOut::whereBetween('request_date', [$from->toDateString(), $to->toDateString()])
            ->where('status', 'approved')
            ->count();
        $pendingStockOuts = StockOut::where('status', 'pending')->count();

        $lowStockItems = Item::with(['unit', 'category'])
            ->where('is_active', true)
            ->where('min_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderBy('current_stock')
            ->limit(8)
            ->get();

        $lowStockCount = Item::where('is_active', true)
            ->where('min_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->count();

        $expiringBatches = ItemBatch::with(['item.unit', 'location'])
            ->where('remaining_qty', '>', 0)
            ->whereNotNull('expired_date')
            ->whereDate('expired_date', '<=', now()->addDays($warningDays)->toDateString())
            ->orderBy('expired_date')
            ->limit(8)
            ->get();

        $expiringCount = ItemBatch::where('remaining_qty', '>', 0)
            ->whereNotNull('expired_date')
            ->whereDate('expired_date', '<=', now()->addDays($warningDays)->toDateString())
            ->count();

        // Data grafik per hari (masuk vs keluar)
        $movements = StockMovement::query()
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('movement_type', ['in', 'out'])
            ->selectRaw('DATE(created_at) as move_date, movement_type, SUM(ABS(qty_change)) as total_qty')
            ->groupBy('move_date', 'movement_type')
            ->orderBy('move_date')
            ->get();

        $chartLabels = [];
        $chartIn = [];
        $chartOut = [];

        $cursor = $from->copy()->startOfDay();
        $endDay = $to->copy()->startOfDay();
        $inMap = $movements->where('movement_type', 'in')->pluck('total_qty', 'move_date');
        $outMap = $movements->where('movement_type', 'out')->pluck('total_qty', 'move_date');

        while ($cursor->lte($endDay)) {
            $dateStr = $cursor->toDateString();
            $chartLabels[] = $cursor->format('d M');
            $chartIn[] = (float) ($inMap[$dateStr] ?? 0);
            $chartOut[] = (float) ($outMap[$dateStr] ?? 0);
            $cursor->addDay();
        }

        return view('dashboard', compact(
            'period',
            'from',
            'to',
            'warningDays',
            'totalItems',
            'stockInCount',
            'stockOutCount',
            'pendingStockOuts',
            'lowStockItems',
            'lowStockCount',
            'expiringBatches',
            'expiringCount',
            'chartLabels',
            'chartIn',
            'chartOut'
        ));
    }
}
