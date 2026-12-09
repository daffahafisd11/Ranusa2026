<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Region;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = $request->query('category');
        $regionSlug = $request->query('region');
        $type = $request->query('type');
        $sort = $request->query('sort', 'latest');
        $viewMode = $request->query('view', 'grid') === 'list' ? 'list' : 'grid';

        $query = Business::query()
            ->publiclyVisible()
            ->with(['category', 'region', 'activePromotion']);

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('region', fn (Builder $r) => $r->where('name', 'like', "%{$search}%")->orWhere('province', 'like', "%{$search}%"));
            });
        }

        if ($categorySlug) {
            $query->whereHas('category', fn (Builder $c) => $c->where('slug', $categorySlug));
        }

        if ($regionSlug) {
            $query->whereHas('region', fn (Builder $r) => $r->where('slug', $regionSlug));
        }

        if ($type && in_array($type, [Business::TYPE_UMKM, Business::TYPE_CULINARY, Business::TYPE_TOURISM, Business::TYPE_CREATIVE], true)) {
            $query->where('business_type', $type);
        }

        // Sponsored listings clearly separated in top spotlight strip when browsing without narrow sort
        $sponsoredBusinesses = Business::query()
            ->publiclyVisible()
            ->whereHas('activePromotion')
            ->with(['category', 'region', 'activePromotion'])
            ->take(3)
            ->get();

        match ($sort) {
            'popular' => $query->orderByDesc('views_count')->orderByDesc('rating_avg'),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('reviews_count'),
            default => $query->latest('verified_at')->latest('id'),
        };

        $businesses = $query->paginate(9)->withQueryString();
        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('public.explore', compact(
            'businesses',
            'sponsoredBusinesses',
            'categories',
            'regions',
            'search',
            'categorySlug',
            'regionSlug',
            'type',
            'sort',
            'viewMode'
        ));
    }

    public function hiddenGems(Request $request): View
    {
        $regionSlug = $request->query('region');
        $categorySlug = $request->query('category');

        $query = Business::query()
            ->publiclyVisible()
            ->hiddenGems()
            ->with(['category', 'region', 'activePromotion']);

        if ($regionSlug) {
            $query->whereHas('region', fn (Builder $r) => $r->where('slug', $regionSlug));
        }

        if ($categorySlug) {
            $query->whereHas('category', fn (Builder $c) => $c->where('slug', $categorySlug));
        }

        $hiddenGems = $query->latest('verified_at')->paginate(9)->withQueryString();
        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('public.hidden-gems', compact('hiddenGems', 'categories', 'regions', 'regionSlug', 'categorySlug'));
    }
}
