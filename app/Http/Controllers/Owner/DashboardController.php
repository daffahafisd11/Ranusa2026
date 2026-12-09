<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function __invoke(Request $request): View
    {
        $owner = $request->user();
        $analyticsData = $this->analytics->getOwnerAnalytics($owner);

        $businesses = $owner->businesses()
            ->with(['category', 'region', 'activePromotion'])
            ->withCount(['photos', 'products', 'reviews'])
            ->latest()
            ->get();

        $recentTransactions = $owner->transactions()
            ->with(['business', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', [
            'businesses' => $businesses,
            'summary' => $analyticsData['summary'],
            'chart' => $analyticsData['chart'],
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
