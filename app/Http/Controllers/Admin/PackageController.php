<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = PromotionPackage::query()
            ->withCount(['transactions', 'promotions'])
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'max_photos' => ['required', 'integer', 'min:5', 'max:100'],
            'max_products' => ['required', 'integer', 'min:10', 'max:500'],
            'includes_featured' => ['nullable', 'boolean'],
            'includes_spotlight' => ['nullable', 'boolean'],
            'includes_promo_campaign' => ['nullable', 'boolean'],
            'includes_advanced_analytics' => ['nullable', 'boolean'],
        ]);

        PromotionPackage::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'duration_days' => $validated['duration_days'],
            'max_photos' => $validated['max_photos'],
            'max_products' => $validated['max_products'],
            'includes_featured' => $request->boolean('includes_featured'),
            'includes_spotlight' => $request->boolean('includes_spotlight'),
            'includes_promo_campaign' => $request->boolean('includes_promo_campaign'),
            'includes_advanced_analytics' => $request->boolean('includes_advanced_analytics'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Paket promosi baru berhasil dibuat.');
    }

    public function update(Request $request, PromotionPackage $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'price' => ['required', 'integer', 'min:1000', 'max:100000000'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'max_photos' => ['required', 'integer', 'min:5', 'max:100'],
            'max_products' => ['required', 'integer', 'min:10', 'max:500'],
            'includes_featured' => ['nullable', 'boolean'],
            'includes_spotlight' => ['nullable', 'boolean'],
            'includes_promo_campaign' => ['nullable', 'boolean'],
            'includes_advanced_analytics' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $package->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'duration_days' => $validated['duration_days'],
            'max_photos' => $validated['max_photos'],
            'max_products' => $validated['max_products'],
            'includes_featured' => $request->boolean('includes_featured'),
            'includes_spotlight' => $request->boolean('includes_spotlight'),
            'includes_promo_campaign' => $request->boolean('includes_promo_campaign'),
            'includes_advanced_analytics' => $request->boolean('includes_advanced_analytics'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Paket {$package->name} berhasil diperbarui.");
    }

    public function destroy(PromotionPackage $package): RedirectResponse
    {
        if ($package->transactions()->exists() || $package->promotions()->exists()) {
            return back()->with('error', 'Paket yang sudah memiliki transaksi atau promosi tidak dapat dihapus. Nonaktifkan saja paket ini.');
        }

        $package->delete();

        return back()->with('success', 'Paket promosi berhasil dihapus.');
    }
}
