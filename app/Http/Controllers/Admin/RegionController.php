<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionController extends Controller
{
    public function index(): View
    {
        $regions = Region::query()->withCount('businesses')->orderBy('province')->orderBy('name')->get();

        return view('admin.regions.index', compact('regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['kota', 'kabupaten', 'provinsi', 'kawasan'])],
            'description' => ['nullable', 'string', 'max:600'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        Region::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'province' => $validated['province'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Wilayah baru berhasil ditambahkan.');
    }

    public function update(Request $request, Region $region): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['kota', 'kabupaten', 'provinsi', 'kawasan'])],
            'description' => ['nullable', 'string', 'max:600'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $region->update([
            'name' => $validated['name'],
            'province' => $validated['province'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', "Wilayah {$region->name} diperbarui.");
    }

    public function destroy(Region $region): RedirectResponse
    {
        if ($region->businesses()->exists()) {
            return back()->with('error', 'Wilayah masih memiliki bisnis terdaftar.');
        }

        $region->delete();

        return back()->with('success', 'Wilayah berhasil dihapus.');
    }
}
