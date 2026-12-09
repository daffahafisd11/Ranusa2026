<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessOperatingHour;
use App\Models\BusinessPhoto;
use App\Models\BusinessProduct;
use App\Models\Category;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        $businesses = $request->user()
            ->businesses()
            ->with(['category', 'region', 'activePromotion'])
            ->withCount(['photos', 'products', 'reviews'])
            ->latest()
            ->paginate(10);

        return view('owner.businesses.index', compact('businesses'));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('owner.businesses.create', compact('categories', 'regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Business::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'business_type' => ['required', Rule::in([Business::TYPE_UMKM, Business::TYPE_CULINARY, Business::TYPE_TOURISM, Business::TYPE_CREATIVE])],
            'is_hidden_gem' => ['nullable', 'boolean'],
            'short_description' => ['required', 'string', 'max:280'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'local_story' => ['nullable', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'price_range' => ['nullable', 'string', 'max:120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('businesses/covers', 'public');
        }

        $business = DB::transaction(function () use ($request, $validated, $coverPath) {
            $business = Business::query()->create([
                'user_id' => $request->user()->id,
                'category_id' => $validated['category_id'],
                'region_id' => $validated['region_id'],
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(5)),
                'business_type' => $validated['business_type'],
                'is_hidden_gem' => (bool) ($validated['is_hidden_gem'] ?? false),
                'short_description' => $validated['short_description'],
                'description' => $validated['description'],
                'local_story' => $validated['local_story'] ?? null,
                'address' => $validated['address'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'whatsapp' => $validated['whatsapp'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,
                'website' => $validated['website'] ?? null,
                'instagram' => $validated['instagram'] ?? null,
                'price_range' => $validated['price_range'] ?? null,
                'cover_image' => $coverPath,
                'status' => Business::STATUS_PENDING,
                'is_active' => true,
            ]);

            for ($day = 1; $day <= 7; $day++) {
                BusinessOperatingHour::query()->create([
                    'business_id' => $business->id,
                    'day_of_week' => $day,
                    'open_time' => '08:00',
                    'close_time' => '20:00',
                    'is_closed' => false,
                ]);
            }

            if ($coverPath) {
                BusinessPhoto::query()->create([
                    'business_id' => $business->id,
                    'path' => $coverPath,
                    'caption' => 'Foto sampul ' . $business->name,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }

            return $business;
        });

        return redirect()->route('owner.businesses.edit', $business)
            ->with('success', 'Usaha berhasil didaftarkan dan menunggu persetujuan Admin sebelum dipublikasikan.');
    }

    public function edit(Business $business): View
    {
        $this->authorize('update', $business);

        $business->load(['photos', 'products', 'operatingHours', 'activePromotion.package']);
        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('owner.businesses.edit', compact('business', 'categories', 'regions'));
    }

    public function update(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('update', $business);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'business_type' => ['required', Rule::in([Business::TYPE_UMKM, Business::TYPE_CULINARY, Business::TYPE_TOURISM, Business::TYPE_CREATIVE])],
            'is_hidden_gem' => ['nullable', 'boolean'],
            'short_description' => ['required', 'string', 'max:280'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'local_story' => ['nullable', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:120'],
            'price_range' => ['nullable', 'string', 'max:120'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($business->cover_image && ! str_starts_with($business->cover_image, 'images/') && Storage::disk('public')->exists($business->cover_image)) {
                Storage::disk('public')->delete($business->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('businesses/covers', 'public');
        }

        $validated['is_hidden_gem'] = (bool) ($validated['is_hidden_gem'] ?? false);

        if ($business->status === Business::STATUS_REVISION_REQUIRED) {
            $validated['status'] = Business::STATUS_PENDING;
        }

        $business->update($validated);

        return back()->with('success', 'Profil usaha berhasil diperbarui.');
    }

    public function requestDeletion(Business $business): RedirectResponse
    {
        $this->authorize('delete', $business);

        $business->update([
            'status' => Business::STATUS_DELETION_REQUESTED,
        ]);

        return redirect()->route('owner.businesses.index')
            ->with('success', 'Pengajuan penghapusan usaha telah dikirimkan kepada Admin untuk verifikasi.');
    }

    public function storePhoto(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('update', $business);

        $limit = $business->maxPhotosLimit();
        if ($business->photos()->count() >= $limit) {
            return back()->with('error', "Batas maksimal foto untuk paket Anda saat ini adalah {$limit} foto.");
        }

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        $path = $request->file('photo')->store('businesses/photos', 'public');

        $isFirst = $business->photos()->count() === 0;
        BusinessPhoto::query()->create([
            'business_id' => $business->id,
            'path' => $path,
            'caption' => $validated['caption'] ?? null,
            'is_primary' => $isFirst,
            'sort_order' => $business->photos()->count() + 1,
        ]);

        if (! $business->cover_image) {
            $business->update(['cover_image' => $path]);
        }

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function destroyPhoto(Business $business, BusinessPhoto $photo): RedirectResponse
    {
        $this->authorize('update', $business);

        if ($photo->business_id !== $business->id) {
            abort(404);
        }

        if (! str_starts_with($photo->path, 'images/') && Storage::disk('public')->exists($photo->path)) {
            Storage::disk('public')->delete($photo->path);
        }

        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function storeProduct(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('update', $business);

        $limit = $business->maxProductsLimit();
        if ($business->products()->count() >= $limit) {
            return back()->with('error', "Batas maksimal produk/menu untuk paket Anda saat ini adalah {$limit} item.");
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'description' => ['nullable', 'string', 'max:600'],
            'is_signature' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('businesses/products', 'public');
        }

        BusinessProduct::query()->create([
            'business_id' => $business->id,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_available' => true,
            'is_signature' => (bool) ($validated['is_signature'] ?? false),
            'sort_order' => $business->products()->count() + 1,
        ]);

        return back()->with('success', 'Produk / menu berhasil ditambahkan.');
    }

    public function destroyProduct(Business $business, BusinessProduct $product): RedirectResponse
    {
        $this->authorize('update', $business);

        if ($product->business_id !== $business->id) {
            abort(404);
        }

        if ($product->image && ! str_starts_with($product->image, 'images/') && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function updateHours(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('update', $business);

        $validated = $request->validate([
            'hours' => ['required', 'array'],
            'hours.*.open_time' => ['nullable', 'date_format:H:i'],
            'hours.*.close_time' => ['nullable', 'date_format:H:i'],
            'hours.*.is_closed' => ['nullable', 'boolean'],
        ]);

        foreach (BusinessOperatingHour::DAYS as $day => $label) {
            $row = $validated['hours'][$day] ?? [];
            BusinessOperatingHour::query()->updateOrCreate(
                ['business_id' => $business->id, 'day_of_week' => $day],
                [
                    'open_time' => ! empty($row['is_closed']) ? null : ($row['open_time'] ?? '08:00'),
                    'close_time' => ! empty($row['is_closed']) ? null : ($row['close_time'] ?? '20:00'),
                    'is_closed' => ! empty($row['is_closed']),
                ]
            );
        }

        return back()->with('success', 'Jam operasional berhasil diperbarui.');
    }
}
