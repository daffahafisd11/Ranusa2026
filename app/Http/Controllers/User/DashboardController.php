<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $bookmarks = $user->bookmarkedBusinesses()
            ->publiclyVisible()
            ->with(['category', 'region', 'activePromotion'])
            ->latest('bookmarks.created_at')
            ->take(4)
            ->get();

        $reviews = $user->reviews()
            ->with('business.region')
            ->latest()
            ->take(5)
            ->get();

        $submissions = $user->submissions()
            ->with(['category', 'region'])
            ->latest()
            ->take(5)
            ->get();

        $counts = [
            'bookmarks' => $user->bookmarks()->count(),
            'reviews' => $user->reviews()->count(),
            'submissions' => $user->submissions()->count(),
            'approved_submissions' => $user->submissions()->where('status', 'approved')->count(),
        ];

        return view('user.dashboard', compact('bookmarks', 'reviews', 'submissions', 'counts'));
    }
}
