<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }
    public function index(Request $request): View
    {
        $query = Category::with('parent')->withCount(['items', 'children']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('parent_id')) {
            if ($request->input('parent_id') === 'root') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->input('parent_id'));
            }
        }

        $categories = $query->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')
            ->paginate(12)
            ->withQueryString();

        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('categories.index', compact('categories', 'parentCategories'));
    }

    public function create(): View
    {
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();

        return view('categories.create', compact('parentCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:categories,code'],
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $category = Category::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'parent_id' => $validated['parent_id'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('create', 'categories', $category->id, null, $category->toArray());

        return redirect()->route('categories.index')
            ->with('success', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function edit(Category $category): View
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('categories', 'code')->ignore($category->id)],
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId && (int) $parentId === $category->id) {
            return back()->withInput()->with('error', 'Kategori tidak boleh menjadi induk dari dirinya sendiri.');
        }

        if ($parentId && $category->children()->exists()) {
            return back()->withInput()->with('error', 'Kategori yang sudah memiliki subkategori tidak dapat dijadikan subkategori.');
        }

        $oldValues = $category->only(['code', 'name', 'parent_id', 'description']);

        $category->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'parent_id' => $parentId,
            'description' => $validated['description'] ?? null,
        ]);

        $this->auditLog->record('update', 'categories', $category->id, $oldValues, $category->only(array_keys($oldValues)));

        return redirect()->route('categories.index')
            ->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return back()->with('error', "Kategori {$category->name} tidak dapat dihapus karena masih digunakan oleh bahan baku.");
        }

        if ($category->children()->exists()) {
            return back()->with('error', "Kategori {$category->name} tidak dapat dihapus karena masih memiliki subkategori.");
        }

        $oldValues = $category->toArray();
        $id = $category->id;
        $name = $category->name;

        $category->delete();
        $this->auditLog->record('delete', 'categories', $id, $oldValues, null);

        return redirect()->route('categories.index')
            ->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
