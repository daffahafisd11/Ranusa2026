<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessClick;
use App\Models\Review;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function show(Request $request, Business $business): View
    {
        $this->authorize('view', $business);

        $business->load([
            'category',
            'region',
            'owner',
            'photos',
            'products' => fn ($q) => $q->where('is_available', true),
            'operatingHours',
            'activePromotion',
        ]);

        if ($business->status === Business::STATUS_APPROVED && $business->is_active) {
            $this->analytics->recordBusinessView($business, $request);
        }

        $reviews = $business->reviews()
            ->where('status', Review::STATUS_PUBLISHED)
            ->with(['user', 'reply.user'])
            ->latest()
            ->paginate(6);

        $userReview = $request->user()
            ? $business->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        $isBookmarked = $request->user()
            ? $request->user()->bookmarks()->where('business_id', $business->id)->exists()
            : false;

        $relatedBusinesses = Business::query()
            ->publiclyVisible()
            ->where('id', '!=', $business->id)
            ->where(function ($q) use ($business) {
                $q->where('region_id', $business->region_id)
                    ->orWhere('category_id', $business->category_id);
            })
            ->with(['category', 'region', 'activePromotion'])
            ->orderByDesc('rating_avg')
            ->take(3)
            ->get();

        return view('public.business-show', compact(
            'business',
            'reviews',
            'userReview',
            'isBookmarked',
            'relatedBusinesses'
        ));
    }

    public function trackClick(Request $request, Business $business, string $type): RedirectResponse
    {
        $this->authorize('view', $business);

        $this->analytics->recordBusinessClick($business, $type, $request);

        return match ($type) {
            BusinessClick::TYPE_WHATSAPP => redirect()->away($business->whatsappUrl() ?? route('businesses.show', $business->slug)),
            BusinessClick::TYPE_LOCATION => redirect()->away(
                ($business->latitude && $business->longitude)
                    ? "https://www.openstreetmap.org/?mlat={$business->latitude}&mlon={$business->longitude}#map=16/{$business->latitude}/{$business->longitude}"
                    : route('businesses.show', $business->slug)
            ),
            BusinessClick::TYPE_WEBSITE => redirect()->away($business->website ?: route('businesses.show', $business->slug)),
            default => redirect()->route('businesses.show', $business->slug),
        };
    }
}
