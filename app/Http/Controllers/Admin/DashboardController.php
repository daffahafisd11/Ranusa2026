<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Submission;
use App\Models\Transaction;
use App\Services\AnalyticsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private AnalyticsService $analytics)
    {
    }

    public function __invoke(): View
    {
        $data = $this->analytics->getAdminDashboardData();

        $pendingBusinesses = Business::query()
            ->whereIn('status', [Business::STATUS_PENDING, Business::STATUS_UNDER_REVIEW, Business::STATUS_DELETION_REQUESTED])
            ->with(['owner', 'category', 'region'])
            ->latest()
            ->take(5)
            ->get();

        $pendingSubmissions = Submission::query()
            ->whereIn('status', [Submission::STATUS_PENDING, Submission::STATUS_UNDER_REVIEW])
            ->with(['user', 'category', 'region'])
            ->latest()
            ->take(5)
            ->get();

        $recentTransactions = Transaction::query()
            ->with(['user', 'business', 'package'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $data['stats'],
            'charts' => $data['charts'],
            'pendingBusinesses' => $pendingBusinesses,
            'pendingSubmissions' => $pendingSubmissions,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
