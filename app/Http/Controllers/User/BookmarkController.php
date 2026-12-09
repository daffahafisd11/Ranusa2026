<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookmarkController extends Controller
{
    public function index(Request $request): View
    {
        $bookmarks = $request->user()
            ->bookmarkedBusinesses()
            ->publiclyVisible()
            ->with(['category', 'region', 'activePromotion'])
            ->latest('bookmarks.created_at')
            ->paginate(9);

        return view('user.bookmarks.index', compact('bookmarks'));
    }

    public function toggle(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('view', $business);

        $existing = Bookmark::query()
            ->where('user_id', $request->user()->id)
            ->where('business_id', $business->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', "{$business->name} dihapus dari daftar simpanan.");
        }

        Bookmark::query()->firstOrCreate([
            'user_id' => $request->user()->id,
            'business_id' => $business->id,
        ]);

        return back()->with('success', "{$business->name} ditambahkan ke tempat tersimpan.");
    }
}
