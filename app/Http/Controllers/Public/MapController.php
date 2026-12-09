<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');
        $type = $request->query('type');
        $regionSlug = $request->query('region');
        $onlyHiddenGems = $request->boolean('hidden_gem');

        $query = Business::query()
            ->publiclyVisible()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with(['category', 'region', 'activePromotion']);

        if ($categorySlug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($regionSlug) {
            $query->whereHas('region', fn ($q) => $q->where('slug', $regionSlug));
        }

        if ($type) {
            $query->where('business_type', $type);
        }

        if ($onlyHiddenGems) {
            $query->hiddenGems();
        }

        $businesses = $query->get();

        $markers = $businesses->map(fn (Business $b) => [
            'id' => $b->id,
            'name' => $b->name,
            'slug' => $b->slug,
            'type' => $b->business_type,
            'type_label' => $b->businessTypeLabel(),
            'category' => $b->category?->name ?? 'Potensi Lokal',
            'region' => trim(($b->region?->name ?? '') . ', ' . ($b->region?->province ?? ''), ', '),
            'address' => $b->address,
            'lat' => (float) $b->latitude,
            'lng' => (float) $b->longitude,
            'is_hidden_gem' => (bool) $b->is_hidden_gem,
            'is_sponsored' => $b->hasActivePromotion(),
            'rating' => number_format($b->rating_avg, 1),
            'cover_url' => $b->coverImageUrl(),
            'detail_url' => route('businesses.show', $b->slug),
        ])->values();

        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('public.map', compact(
            'markers',
            'categories',
            'regions',
            'categorySlug',
            'type',
            'regionSlug',
            'onlyHiddenGems'
        ));
    }
}
