<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }
    public function index(Request $request): View
    {
        $query = Supplier::withCount('stockIns');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('permit_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === '1');
        }

        $suppliers = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:suppliers,code'],
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'permit_number' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $supplier = Supplier::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'contact_person' => $validated['contact_person'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'permit_number' => $validated['permit_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->auditLog->record('create', 'suppliers', $supplier->id, null, $supplier->toArray());

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier {$supplier->name} berhasil ditambahkan.");
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('suppliers', 'code')->ignore($supplier->id)],
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'permit_number' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
        ]);

        $oldValues = $supplier->only([
            'code', 'name', 'contact_person', 'phone', 'email', 'address', 'permit_number', 'is_active',
        ]);

        $supplier->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'contact_person' => $validated['contact_person'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'permit_number' => $validated['permit_number'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->auditLog->record('update', 'suppliers', $supplier->id, $oldValues, $supplier->only(array_keys($oldValues)));

        return redirect()->route('suppliers.index')
            ->with('success', "Data supplier {$supplier->name} berhasil diperbarui.");
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->isInUse()) {
            $oldStatus = $supplier->is_active;
            $supplier->update(['is_active' => false]);
            $this->auditLog->record('deactivate', 'suppliers', $supplier->id, ['is_active' => $oldStatus], ['is_active' => false]);

            return redirect()->route('suppliers.index')
                ->with('warning', "Supplier {$supplier->name} memiliki riwayat transaksi sehingga dinonaktifkan (bukan dihapus).");
        }

        $oldValues = $supplier->toArray();
        $id = $supplier->id;
        $name = $supplier->name;

        $supplier->delete();
        $this->auditLog->record('delete', 'suppliers', $id, $oldValues, null);

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier {$name} berhasil dihapus.");
    }
}
