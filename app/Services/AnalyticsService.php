<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessClick;
use App\Models\BusinessView;
use App\Models\Category;
use App\Models\Promotion;
use App\Models\Region;
use App\Models\Report;
use App\Models\Submission;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function recordBusinessView(Business $business, Request $request): void
    {
        $today = now()->toDateString();
        $sessionKey = "viewed_business_{$business->id}_{$today}";

        if ($request->hasSession() && $request->session()->has($sessionKey)) {
            return;
        }

        BusinessView::query()->create([
            'business_id' => $business->id,
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 250),
            'referer' => substr((string) $request->headers->get('referer', ''), 0, 250),
            'viewed_date' => $today,
            'created_at' => now(),
        ]);

        $business->increment('views_count');

        if ($request->hasSession()) {
            $request->session()->put($sessionKey, true);
        }
    }

    public function recordBusinessClick(Business $business, string $type, Request $request): void
    {
        if (! in_array($type, [
            BusinessClick::TYPE_WHATSAPP,
            BusinessClick::TYPE_LOCATION,
            BusinessClick::TYPE_WEBSITE,
            BusinessClick::TYPE_INSTAGRAM,
        ], true)) {
            return;
        }

        BusinessClick::query()->create([
            'business_id' => $business->id,
            'user_id' => $request->user()?->id,
            'click_type' => $type,
            'ip_address' => $request->ip(),
            'clicked_date' => now()->toDateString(),
            'created_at' => now(),
        ]);
    }

    public function getAdminDashboardData(): array
    {
        $totalUsers = User::query()->where('role', User::ROLE_USER)->count();
        $totalOwners = User::query()->where('role', User::ROLE_OWNER)->count();
        $totalBusinesses = Business::query()->count();
        $approvedBusinesses = Business::query()->where('status', Business::STATUS_APPROVED)->count();
        $pendingBusinesses = Business::query()->whereIn('status', [Business::STATUS_PENDING, Business::STATUS_UNDER_REVIEW, Business::STATUS_DELETION_REQUESTED])->count();
        $pendingSubmissions = Submission::query()->whereIn('status', [Submission::STATUS_PENDING, Submission::STATUS_UNDER_REVIEW])->count();
        $pendingReports = Report::query()->where('status', Report::STATUS_PENDING)->count();

        $midtransRevenue = (int) Transaction::query()
            ->where('status', Transaction::STATUS_PAID)
            ->where('is_simulation', false)
            ->sum('amount');

        $simulationRevenue = (int) Transaction::query()
            ->where('status', Transaction::STATUS_PAID)
            ->where('is_simulation', true)
            ->sum('amount');

        $paidTransactionsCount = Transaction::query()->where('status', Transaction::STATUS_PAID)->count();
        $activePromotionsCount = Promotion::query()->active()->count();

        // Last 7 days user registrations
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $userGrowthRaw = User::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('day')
            ->pluck('total', 'day');

        $userGrowthChart = [
            'labels' => $days->map(fn (Carbon $d) => $d->translatedFormat('d M'))->values()->all(),
            'data' => $days->map(fn (Carbon $d) => (int) ($userGrowthRaw[$d->toDateString()] ?? 0))->values()->all(),
        ];

        $categoryDistribution = Category::query()
            ->withCount(['businesses' => fn ($q) => $q->where('status', Business::STATUS_APPROVED)])
            ->orderByDesc('businesses_count')
            ->get();

        $regionDistribution = Region::query()
            ->withCount(['businesses' => fn ($q) => $q->where('status', Business::STATUS_APPROVED)])
            ->orderByDesc('businesses_count')
            ->get();

        return [
            'stats' => [
                'total_users' => $totalUsers,
                'total_owners' => $totalOwners,
                'total_businesses' => $totalBusinesses,
                'approved_businesses' => $approvedBusinesses,
                'pending_businesses' => $pendingBusinesses,
                'pending_submissions' => $pendingSubmissions,
                'pending_reports' => $pendingReports,
                'paid_transactions_count' => $paidTransactionsCount,
                'midtrans_revenue' => $midtransRevenue,
                'simulation_revenue' => $simulationRevenue,
                'active_promotions_count' => $activePromotionsCount,
            ],
            'charts' => [
                'user_growth' => $userGrowthChart,
                'categories' => [
                    'labels' => $categoryDistribution->pluck('name')->values()->all(),
                    'data' => $categoryDistribution->pluck('businesses_count')->values()->all(),
                ],
                'regions' => [
                    'labels' => $regionDistribution->pluck('name')->values()->all(),
                    'data' => $regionDistribution->pluck('businesses_count')->values()->all(),
                ],
            ],
        ];
    }

    public function getOwnerAnalytics(User $owner, ?int $businessId = null): array
    {
        $businesses = $owner->businesses()->with('activePromotion')->get();
        $selectedIds = $businessId
            ? $businesses->where('id', $businessId)->pluck('id')
            : $businesses->pluck('id');

        $days = collect(range(13, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));

        $viewsByDay = BusinessView::query()
            ->selectRaw('viewed_date, COUNT(*) as total')
            ->whereIn('business_id', $selectedIds)
            ->where('viewed_date', '>=', Carbon::today()->subDays(13)->toDateString())
            ->groupBy('viewed_date')
            ->pluck('total', 'viewed_date');

        $whatsappByDay = BusinessClick::query()
            ->selectRaw('clicked_date, COUNT(*) as total')
            ->whereIn('business_id', $selectedIds)
            ->where('click_type', BusinessClick::TYPE_WHATSAPP)
            ->where('clicked_date', '>=', Carbon::today()->subDays(13)->toDateString())
            ->groupBy('clicked_date')
            ->pluck('total', 'clicked_date');

        $locationByDay = BusinessClick::query()
            ->selectRaw('clicked_date, COUNT(*) as total')
            ->whereIn('business_id', $selectedIds)
            ->where('click_type', BusinessClick::TYPE_LOCATION)
            ->where('clicked_date', '>=', Carbon::today()->subDays(13)->toDateString())
            ->groupBy('clicked_date')
            ->pluck('total', 'clicked_date');

        $totalViews = (int) BusinessView::query()->whereIn('business_id', $selectedIds)->count();
        $whatsappClicks = (int) BusinessClick::query()->whereIn('business_id', $selectedIds)->where('click_type', BusinessClick::TYPE_WHATSAPP)->count();
        $locationClicks = (int) BusinessClick::query()->whereIn('business_id', $selectedIds)->where('click_type', BusinessClick::TYPE_LOCATION)->count();

        $totalReviews = (int) $businesses->when($businessId, fn ($c) => $c->where('id', $businessId))->sum('reviews_count');
        $ratedBusinesses = $businesses->when($businessId, fn ($c) => $c->where('id', $businessId))->where('reviews_count', '>', 0);
        $avgRating = $ratedBusinesses->isNotEmpty() ? round((float) $ratedBusinesses->avg('rating_avg'), 2) : 0.0;

        return [
            'businesses' => $businesses,
            'summary' => [
                'total_views' => $totalViews,
                'whatsapp_clicks' => $whatsappClicks,
                'location_clicks' => $locationClicks,
                'total_reviews' => $totalReviews,
                'avg_rating' => $avgRating,
                'active_promotions' => $businesses->filter(fn (Business $b) => $b->hasActivePromotion())->count(),
            ],
            'chart' => [
                'labels' => $days->map(fn (Carbon $d) => $d->translatedFormat('d M'))->values()->all(),
                'views' => $days->map(fn (Carbon $d) => (int) ($viewsByDay[$d->toDateString()] ?? 0))->values()->all(),
                'whatsapp' => $days->map(fn (Carbon $d) => (int) ($whatsappByDay[$d->toDateString()] ?? 0))->values()->all(),
                'location' => $days->map(fn (Carbon $d) => (int) ($locationByDay[$d->toDateString()] ?? 0))->values()->all(),
            ],
        ];
    }
}
