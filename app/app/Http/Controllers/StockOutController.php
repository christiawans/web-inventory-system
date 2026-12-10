<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockOut;
use App\Services\StockOutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOutController extends Controller
{
    public function __construct(private readonly StockOutService $stockOutService)
    {
    }

    public function index(Request $request): View
    {
        $query = StockOut::with(['requester', 'approver'])->withCount('items');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('request_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('request_date', '<=', $dateTo);
        }

        $stockOuts = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('stock-outs.index', compact('stockOuts'));
    }

    public function create(): View
    {
        $items = Item::with('unit')
            ->where('is_active', true)
            ->where('current_stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('stock-outs.create', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'request_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:150'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.qty' => ['required', 'numeric', 'gt:0'],
        ]);

        $stockOut = $this->stockOutService->createRequest($validated, (int) auth()->id());

        return redirect()->route('stock-outs.show', $stockOut)
            ->with('success', "Pengajuan barang keluar {$stockOut->reference_number} berhasil dibuat dan menunggu persetujuan.");
    }

    public function show(StockOut $stockOut): View
    {
        $stockOut->load(['requester', 'approver', 'items.item.unit']);

        return view('stock-outs.show', compact('stockOut'));
    }

    public function approve(StockOut $stockOut): RedirectResponse
    {
        $this->stockOutService->approve($stockOut, (int) auth()->id());

        return redirect()->route('stock-outs.show', $stockOut)
            ->with('success', "Permintaan {$stockOut->reference_number} disetujui dan stok dipotong secara FEFO.");
    }

    public function reject(Request $request, StockOut $stockOut): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->stockOutService->reject($stockOut, (int) auth()->id(), $validated['rejection_reason']);

        return redirect()->route('stock-outs.show', $stockOut)
            ->with('warning', "Permintaan {$stockOut->reference_number} telah ditolak.");
    }
}
