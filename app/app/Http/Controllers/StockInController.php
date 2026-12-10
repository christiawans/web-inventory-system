<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Services\StockInService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function __construct(private readonly StockInService $stockInService)
    {
    }

    public function index(Request $request): View
    {
        $query = StockIn::with(['supplier', 'user'])->withCount('items');

        if ($search = trim((string) $request->input('search'))) {
            $query->where('reference_number', 'like', "%{$search}%");
        }

        if ($supplierId = $request->input('supplier_id')) {
            $query->where('supplier_id', $supplierId);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        $stockIns = $query->orderByDesc('transaction_date')->orderByDesc('id')->paginate(10)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stock-ins.index', compact('stockIns', 'suppliers'));
    }

    public function create(): View
    {
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $items = Item::with(['unit', 'defaultLocation'])->where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('stock-ins.create', compact('suppliers', 'items', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_date' => ['required', 'date'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.location_id' => ['required', 'exists:locations,id'],
            'items.*.batch_code' => ['required', 'string', 'max:60'],
            'items.*.expired_date' => ['nullable', 'date'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $stockIn = $this->stockInService->create($validated, (int) auth()->id());

        return redirect()->route('stock-ins.show', $stockIn)
            ->with('success', "Transaksi barang masuk {$stockIn->reference_number} berhasil dicatat.");
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['supplier', 'user', 'items.item.unit', 'items.location']);

        return view('stock-ins.show', compact('stockIn'));
    }
}
