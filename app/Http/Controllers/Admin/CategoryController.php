<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->ordered()->withCount('businesses')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['umkm', 'culinary', 'tourism', 'creative', 'hidden_gem'])],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Category::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'type' => $validated['type'],
            'icon' => ($validated['icon'] ?? null) ?: 'compass',
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['umkm', 'culinary', 'tourism', 'creative', 'hidden_gem'])],
            'icon' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'icon' => ($validated['icon'] ?? null) ?: ($category->icon ?: 'compass'),
            'description' => array_key_exists('description', $validated) ? $validated['description'] : $category->description,
            'sort_order' => $validated['sort_order'] ?? $category->sort_order ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kategori {$category->name} diperbarui.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $hasRelations = Business::withTrashed()->where('category_id', $category->id)->exists()
            || Submission::withTrashed()->where('category_id', $category->id)->exists();

        if ($hasRelations) {
            $fallback = Category::query()->where('id', '!=', $category->id)->ordered()->first();
            if (! $fallback) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya kategori yang masih memiliki usaha/pengajuan.');
            }

            $deletedName = $category->name;
            DB::transaction(function () use ($category, $fallback) {
                Business::withTrashed()->where('category_id', $category->id)->update(['category_id' => $fallback->id]);
                Submission::withTrashed()->where('category_id', $category->id)->update(['category_id' => $fallback->id]);
                $category->delete();
            });

            return back()->with('success', "Kategori {$deletedName} dihapus dan data terkait dipindahkan ke {$fallback->name}.");
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
