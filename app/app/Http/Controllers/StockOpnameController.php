<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\StockOpname;
use App\Services\StockOpnameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function __construct(private readonly StockOpnameService $opnameService)
    {
    }

    public function index(Request $request): View
    {
        $query = StockOpname::with(['location', 'creator', 'approver'])->withCount('items');

        if ($search = trim((string) $request->input('search'))) {
            $query->where('opname_number', 'like', "%{$search}%");
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($locationId = $request->input('location_id')) {
            $query->where('location_id', $locationId);
        }

        $opnames = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('stock-opnames.index', compact('opnames', 'locations'));
    }

    public function create(): View
    {
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('stock-opnames.create', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'opname_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $opname = $this->opnameService->createSession($validated, (int) auth()->id());

        return redirect()->route('stock-opnames.show', $opname)
            ->with('success', "Sesi Stock Opname {$opname->opname_number} berhasil dibuat. Silakan input hasil hitung fisik.");
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['location', 'creator', 'approver', 'items.item.unit']);

        return view('stock-opnames.show', compact('stockOpname'));
    }

    public function submitCounts(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $validated = $request->validate([
            'counts' => ['required', 'array'],
            'counts.*.physical_stock' => ['required', 'numeric', 'min:0'],
            'counts.*.reason' => ['nullable', 'string', 'max:300'],
        ]);

        $this->opnameService->submitCounts($stockOpname, $validated['counts'], (int) auth()->id());

        return redirect()->route('stock-opnames.show', $stockOpname)
            ->with('success', "Hasil hitung fisik {$stockOpname->opname_number} berhasil diajukan untuk peninjauan.");
    }

    public function approve(StockOpname $stockOpname): RedirectResponse
    {
        $this->opnameService->approve($stockOpname, (int) auth()->id());

        return redirect()->route('stock-opnames.show', $stockOpname)
            ->with('success', "Penyesuaian Stock Opname {$stockOpname->opname_number} disetujui dan stok telah diperbarui.");
    }

    public function reject(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        $this->opnameService->reject($stockOpname, (int) auth()->id(), $validated['notes'] ?? null);

        return redirect()->route('stock-opnames.show', $stockOpname)
            ->with('warning', "Sesi opname {$stockOpname->opname_number} ditutup/ditolak tanpa penyesuaian stok.");
    }
}
