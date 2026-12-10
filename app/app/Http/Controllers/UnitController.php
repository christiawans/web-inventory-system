<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }
    public function index(Request $request): View
    {
        $query = Unit::withCount('items');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('symbol', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($type = $request->input('unit_type')) {
            $query->where('unit_type', $type);
        }

        $units = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('units.index', compact('units'));
    }

    public function create(): View
    {
        return view('units.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:units,code'],
            'symbol' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:80'],
            'unit_type' => ['required', Rule::in(array_keys(Unit::TYPES))],
        ]);

        $unit = Unit::create($validated);
        $this->auditLog->record('create', 'units', $unit->id, null, $unit->toArray());

        return redirect()->route('units.index')
            ->with('success', "Satuan {$unit->name} ({$unit->symbol}) berhasil ditambahkan.");
    }

    public function edit(Unit $unit): View
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('units', 'code')->ignore($unit->id)],
            'symbol' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:80'],
            'unit_type' => ['required', Rule::in(array_keys(Unit::TYPES))],
        ]);

        $oldValues = $unit->only(['code', 'symbol', 'name', 'unit_type']);
        $unit->update($validated);
        $this->auditLog->record('update', 'units', $unit->id, $oldValues, $unit->only(array_keys($oldValues)));

        return redirect()->route('units.index')
            ->with('success', "Satuan {$unit->name} berhasil diperbarui.");
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        if ($unit->isInUse()) {
            return back()->with('error', "Satuan {$unit->name} tidak dapat dihapus karena masih digunakan oleh bahan baku.");
        }

        $oldValues = $unit->toArray();
        $id = $unit->id;
        $name = $unit->name;

        $unit->delete();
        $this->auditLog->record('delete', 'units', $id, $oldValues, null);

        return redirect()->route('units.index')
            ->with('success', "Satuan {$name} berhasil dihapus.");
    }
}
