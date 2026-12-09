<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Review::query()
            ->with(['user', 'business.region', 'reply'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'status'));
    }

    public function moderate(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('moderate', $review);

        $validated = $request->validate([
            'status' => ['required', Rule::in([Review::STATUS_PUBLISHED, Review::STATUS_HIDDEN, Review::STATUS_FLAGGED])],
            'moderation_note' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update($validated);
        $review->business->recalculateRating();

        return back()->with('success', 'Status moderasi ulasan berhasil diperbarui.');
    }
}
