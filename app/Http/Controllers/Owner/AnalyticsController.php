<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function index(Request $request): View
    {
        $businessId = $request->integer('business_id') ?: null;
        $data = $this->analytics->getOwnerAnalytics($request->user(), $businessId);

        return view('owner.analytics.index', [
            'businesses' => $data['businesses'],
            'selectedBusinessId' => $businessId,
            'summary' => $data['summary'],
            'chart' => $data['chart'],
        ]);
    }
}
