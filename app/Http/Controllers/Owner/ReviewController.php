<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $owner = $request->user();
        $businessIds = $owner->businesses()->pluck('id');

        $reviews = Review::query()
            ->whereIn('business_id', $businessIds)
            ->where('status', Review::STATUS_PUBLISHED)
            ->with(['user', 'business', 'reply'])
            ->latest()
            ->paginate(10);

        return view('owner.reviews.index', compact('reviews'));
    }

    public function reply(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('reply', $review);

        $validated = $request->validate([
            'reply' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        ReviewReply::query()->updateOrCreate(
            ['review_id' => $review->id],
            [
                'user_id' => $request->user()->id,
                'reply' => $validated['reply'],
            ]
        );

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }
}
