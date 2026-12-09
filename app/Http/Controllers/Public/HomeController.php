<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\Region;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['businesses' => fn ($q) => $q->publiclyVisible()])
            ->get();

        $spotlightPromotions = Promotion::query()
            ->active()
            ->where('is_spotlight', true)
            ->with(['business.category', 'business.region', 'business.activePromotion'])
            ->whereHas('business', fn ($q) => $q->publiclyVisible())
            ->latest('starts_at')
            ->take(4)
            ->get();

        $featuredBusinesses = Business::query()
            ->publiclyVisible()
            ->featured()
            ->with(['category', 'region', 'activePromotion'])
            ->orderByDesc('rating_avg')
            ->orderByDesc('views_count')
            ->take(6)
            ->get();

        $popularRegions = Region::query()
            ->featured()
            ->withCount(['businesses' => fn ($q) => $q->publiclyVisible()])
            ->orderByDesc('businesses_count')
            ->take(6)
            ->get();

        $hiddenGems = Business::query()
            ->publiclyVisible()
            ->hiddenGems()
            ->with(['category', 'region', 'activePromotion'])
            ->latest('verified_at')
            ->take(4)
            ->get();

        $localStories = Business::query()
            ->publiclyVisible()
            ->whereNotNull('local_story')
            ->where('local_story', '!=', '')
            ->with(['category', 'region'])
            ->latest('verified_at')
            ->take(5)
            ->get();

        $stats = [
            'businesses' => Business::query()->publiclyVisible()->count(),
            'regions' => Region::query()->whereHas('businesses', fn ($q) => $q->publiclyVisible())->count(),
            'hidden_gems' => Business::query()->publiclyVisible()->hiddenGems()->count(),
            'reviews' => Review::query()->published()->count(),
        ];

        $settings = [
            'hero_title' => SiteSetting::getValue('hero_title', 'Menemukan Jiwa Nusantara dalam Setiap Karya Lokal'),
            'hero_subtitle' => SiteSetting::getValue('hero_subtitle', 'Kurasi terpercaya UMKM daerah, kuliner tradisional, destinasi wisata, dan hidden gems Indonesia.'),
        ];

        return view('public.home', compact(
            'categories',
            'spotlightPromotions',
            'featuredBusinesses',
            'popularRegions',
            'hiddenGems',
            'localStories',
            'stats',
            'settings'
        ));
    }
}
