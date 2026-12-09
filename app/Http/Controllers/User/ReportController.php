<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('view', $business);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Report::query()->create([
            'user_id' => $request->user()->id,
            'reportable_type' => Business::class,
            'reportable_id' => $business->id,
            'reason' => $validated['reason'],
            'description' => $validated['description'] ?? null,
            'status' => Report::STATUS_PENDING,
        ]);

        return back()->with('success', 'Laporan informasi telah diterima dan akan diperiksa oleh tim kurasi RANUSA.');
    }
}
