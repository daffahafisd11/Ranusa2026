<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = $request->user()
            ->reviews()
            ->with(['business' => fn ($q) => $q->withTrashed()->with('region'), 'reply.user'])
            ->latest()
            ->paginate(10);

        return view('user.reviews.index', compact('reviews'));
    }

    public function store(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('create', [Review::class, $business]);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:140'],
            'comment' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        $existing = Review::withTrashed()
            ->where('user_id', $request->user()->id)
            ->where('business_id', $business->id)
            ->first();

        if ($existing && ! $existing->trashed()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk usaha ini. Anda dapat mengedit ulasan Anda.');
        }

        if ($existing && $existing->trashed()) {
            $existing->restore();
            $existing->update([
                'rating' => $validated['rating'],
                'title' => $validated['title'] ?? null,
                'comment' => $validated['comment'],
                'status' => Review::STATUS_PUBLISHED,
                'moderation_note' => null,
            ]);
        } else {
            Review::query()->create([
                'user_id' => $request->user()->id,
                'business_id' => $business->id,
                'rating' => $validated['rating'],
                'title' => $validated['title'] ?? null,
                'comment' => $validated['comment'],
                'status' => Review::STATUS_PUBLISHED,
            ]);
        }

        $business->recalculateRating();

        return back()->with('success', 'Terima kasih! Ulasan Anda berhasil dipublikasikan.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:140'],
            'comment' => ['required', 'string', 'min:10', 'max:1500'],
        ]);

        $review->update($validated);
        $review->business?->recalculateRating();

        return back()->with('success', 'Ulasan Anda berhasil diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        $business = $review->business;
        $review->forceDelete();
        $business?->recalculateRating();

        return back()->with('success', 'Ulasan Anda telah dihapus.');
    }
}
