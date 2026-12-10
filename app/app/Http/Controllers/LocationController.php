<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }
    public function index(Request $request): View
    {
        $query = Location::withCount('items');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('warehouse_name', 'like', "%{$search}%")
                    ->orWhere('rack_code', 'like', "%{$search}%");
            });
        }

        if ($zone = $request->input('zone_type')) {
            $query->where('zone_type', $zone);
        }

        $locations = $query->orderBy('warehouse_name')->orderBy('rack_code')->paginate(10)->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:locations,code'],
            'warehouse_name' => ['required', 'string', 'max:120'],
            'rack_code' => ['required', 'string', 'max:50'],
            'zone_type' => ['required', Rule::in(array_keys(Location::ZONES))],
            'capacity' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $location = Location::create([
            'code' => strtoupper(trim($validated['code'])),
            'warehouse_name' => $validated['warehouse_name'],
            'rack_code' => strtoupper(trim($validated['rack_code'])),
            'zone_type' => $validated['zone_type'],
            'capacity' => $validated['capacity'],
            'current_usage' => 0,
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('create', 'locations', $location->id, null, $location->toArray());

        return redirect()->route('locations.index')
            ->with('success', "Lokasi {$location->warehouse_name} ({$location->rack_code}) berhasil ditambahkan.");
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('locations', 'code')->ignore($location->id)],
            'warehouse_name' => ['required', 'string', 'max:120'],
            'rack_code' => ['required', 'string', 'max:50'],
            'zone_type' => ['required', Rule::in(array_keys(Location::ZONES))],
            'capacity' => ['required', 'numeric', 'min:'.$location->current_usage],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $oldValues = $location->only(['code', 'warehouse_name', 'rack_code', 'zone_type', 'capacity', 'description']);

        $location->update([
            'code' => strtoupper(trim($validated['code'])),
            'warehouse_name' => $validated['warehouse_name'],
            'rack_code' => strtoupper(trim($validated['rack_code'])),
            'zone_type' => $validated['zone_type'],
            'capacity' => $validated['capacity'],
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('update', 'locations', $location->id, $oldValues, $location->only(array_keys($oldValues)));

        return redirect()->route('locations.index')
            ->with('success', "Lokasi {$location->warehouse_name} ({$location->rack_code}) berhasil diperbarui.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->isInUse()) {
            return back()->with('error', "Lokasi {$location->code} tidak dapat dihapus karena masih berisi stok atau digunakan oleh bahan baku/transaksi.");
        }

        $oldValues = $location->toArray();
        $id = $location->id;
        $code = $location->code;

        $location->delete();
        $this->auditLog->record('delete', 'locations', $id, $oldValues, null);

        return redirect()->route('locations.index')
            ->with('success', "Lokasi {$code} berhasil dihapus.");
    }
}
