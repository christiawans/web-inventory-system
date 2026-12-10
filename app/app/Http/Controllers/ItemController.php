<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Unit;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }
    public function index(Request $request): View
    {
        $query = Item::with(['category', 'unit', 'defaultLocation']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($locationId = $request->input('location_id')) {
            $query->where('default_location_id', $locationId);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === '1');
        }

        $items = $query->orderBy('name')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('items.index', compact('items', 'categories', 'locations'));
    }

    public function create(): View
    {
        $categories = Category::with('parent')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('items.create', compact('categories', 'units', 'locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'default_location_id' => ['nullable', 'exists:locations,id'],
            'shelf_life_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $item = Item::create([
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'unit_id' => $validated['unit_id'],
            'default_location_id' => $validated['default_location_id'] ?? null,
            'shelf_life_days' => $validated['shelf_life_days'] ?? null,
            'min_stock' => $validated['min_stock'],
            'is_active' => $request->boolean('is_active', true),
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('create', 'items', $item->id, null, $item->toArray());

        return redirect()->route('items.index')
            ->with('success', "Bahan baku {$item->name} berhasil ditambahkan.");
    }

    public function show(Item $item): View
    {
        $item->load(['category.parent', 'unit', 'defaultLocation']);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::with('parent')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $locations = Location::orderBy('warehouse_name')->orderBy('rack_code')->get();

        return view('items.edit', compact('item', 'categories', 'units', 'locations'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('items', 'sku')->ignore($item->id)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'default_location_id' => ['nullable', 'exists:locations,id'],
            'shelf_life_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldValues = $item->only([
            'sku', 'name', 'category_id', 'unit_id', 'default_location_id',
            'shelf_life_days', 'min_stock', 'is_active', 'description',
        ]);

        // current_stock sengaja tidak disertakan agar tidak bisa dimanipulasi manual dari master barang
        $item->update([
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'unit_id' => $validated['unit_id'],
            'default_location_id' => $validated['default_location_id'] ?? null,
            'shelf_life_days' => $validated['shelf_life_days'] ?? null,
            'min_stock' => $validated['min_stock'],
            'is_active' => $request->boolean('is_active'),
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('update', 'items', $item->id, $oldValues, $item->only(array_keys($oldValues)));

        return redirect()->route('items.index')
            ->with('success', "Bahan baku {$item->name} berhasil diperbarui.");
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->isInUse()) {
            $oldStatus = $item->is_active;
            $item->update(['is_active' => false]);
            $this->auditLog->record('deactivate', 'items', $item->id, ['is_active' => $oldStatus], ['is_active' => false]);

            return redirect()->route('items.index')
                ->with('warning', "Bahan baku {$item->name} memiliki stok atau riwayat transaksi sehingga dinonaktifkan (bukan dihapus).");
        }

        $oldValues = $item->toArray();
        $itemId = $item->id;
        $itemName = $item->name;

        $item->delete();
        $this->auditLog->record('delete', 'items', $itemId, $oldValues, null);

        return redirect()->route('items.index')
            ->with('success', "Bahan baku {$itemName} berhasil dihapus.");
    }
}
