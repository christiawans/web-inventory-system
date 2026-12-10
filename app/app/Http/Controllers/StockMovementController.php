<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function __construct(private readonly StockService $stockService)
    {
    }

    public function index(Request $request): View
    {
        // Ringkasan stok terkini
        $itemsQuery = Item::with(['category', 'unit', 'defaultLocation'])
            ->where('is_active', true);

        if ($search = trim((string) $request->input('search'))) {
            $itemsQuery->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($stockStatus = $request->input('stock_status')) {
            if ($stockStatus === 'empty') {
                $itemsQuery->where('current_stock', '<=', 0);
            } elseif ($stockStatus === 'low') {
                $itemsQuery->where('current_stock', '>', 0)
                    ->where('min_stock', '>', 0)
                    ->whereColumn('current_stock', '<=', 'min_stock');
            } elseif ($stockStatus === 'safe') {
                $itemsQuery->where(function ($q) {
                    $q->where('min_stock', '<=', 0)
                        ->orWhereColumn('current_stock', '>', 'min_stock');
                })->where('current_stock', '>', 0);
            }
        }

        $items = $itemsQuery->orderBy('name')->paginate(10, ['*'], 'items_page')->withQueryString();

        // Batch aktif
        $batchesQuery = ItemBatch::with(['item.unit', 'location'])
            ->where('remaining_qty', '>', 0);

        if ($itemId = $request->input('item_id')) {
            $batchesQuery->where('item_id', $itemId);
        }

        $batches = $batchesQuery->orderByRaw('expired_date IS NULL ASC, expired_date ASC, id ASC')
            ->paginate(10, ['*'], 'batches_page')
            ->withQueryString();

        // Kartu Stok (Mutasi)
        $movementsQuery = StockMovement::with(['item.unit', 'location', 'fromLocation', 'toLocation', 'creator']);

        if ($itemId = $request->input('item_id')) {
            $movementsQuery->where('item_id', $itemId);
        }

        if ($type = $request->input('movement_type')) {
            $movementsQuery->where('movement_type', $type);
        }

        $movements = $movementsQuery->orderByDesc('id')->paginate(12, ['*'], 'moves_page')->withQueryString();

        $allItems = Item::where('is_active', true)->orderBy('name')->get();

        return view('stock-movements.index', compact('items', 'batches', 'movements', 'allItems'));
    }

    public function transferForm(): View
    {
        $batches = ItemBatch::with(['item.unit', 'location'])
            ->where('remaining_qty', '>', 0)
            ->orderBy('item_id')
            ->orderByRaw('expired_date IS NULL ASC, expired_date ASC')
            ->get();

        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('stock-movements.transfer', compact('batches', 'locations'));
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'batch_id' => ['required', 'exists:item_batches,id'],
            'to_location_id' => ['required', 'exists:locations,id'],
            'qty' => ['required', 'numeric', 'gt:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->stockService->transfer($validated, (int) auth()->id());

        return redirect()->route('stock-movements.index')
            ->with('success', 'Mutasi stok antar lokasi berhasil dicatat.');
    }
}
