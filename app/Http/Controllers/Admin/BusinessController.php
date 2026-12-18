<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = Business::query()
            ->with(['owner', 'category', 'region', 'activePromotion'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $businesses = $query->paginate(12)->withQueryString();

        return view('admin.businesses.index', compact('businesses', 'status', 'search'));
    }

    public function show(Business $business): View
    {
        $business->load(['owner', 'category', 'region', 'photos', 'products', 'operatingHours', 'activePromotion']);

        return view('admin.businesses.show', compact('business'));
    }

    public function verify(Request $request, Business $business): RedirectResponse
    {
        $this->authorize('verify', $business);

        $validated = $request->validate([
            'action' => ['required', Rule::in(['approve', 'reject', 'revision_required', 'toggle_featured', 'toggle_active', 'approve_delete'])],
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        switch ($validated['action']) {
            case 'approve':
                $business->update([
                    'status' => Business::STATUS_APPROVED,
                    'rejection_reason' => null,
                    'verified_at' => now(),
                    'verified_by' => $request->user()->id,
                ]);
                $msg = "Bisnis {$business->name} telah disetujui dan dipublikasikan.";
                break;

            case 'reject':
                $request->validate(['rejection_reason' => ['required', 'string', 'min:5']]);
                $business->update([
                    'status' => Business::STATUS_REJECTED,
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                ]);
                $msg = "Bisnis {$business->name} ditolak dengan catatan.";
                break;

            case 'revision_required':
                $request->validate(['rejection_reason' => ['required', 'string', 'min:5']]);
                $business->update([
                    'status' => Business::STATUS_REVISION_REQUIRED,
                    'rejection_reason' => $validated['rejection_reason'],
                    'verified_by' => $request->user()->id,
                ]);
                $msg = "Permintaan revisi dikirimkan kepada pemilik {$business->name}.";
                break;

            case 'toggle_featured':
                $business->update(['is_featured' => ! $business->is_featured]);
                $msg = $business->is_featured ? "{$business->name} ditandai sebagai Unggulan." : "{$business->name} dilepas dari Unggulan.";
                break;

            case 'toggle_active':
                $business->update(['is_active' => ! $business->is_active]);
                $msg = $business->is_active ? "{$business->name} diaktifkan kembali." : "{$business->name} dinonaktifkan.";
                break;

            case 'approve_delete':
                $name = $business->name;
                $business->promotions()
                    ->where('status', \App\Models\Promotion::STATUS_ACTIVE)
                    ->update(['status' => \App\Models\Promotion::STATUS_CANCELLED]);
                $business->delete();

                return redirect()->route('admin.businesses.index')->with('success', "Bisnis {$name} telah dihapus secara resmi.");
        }

        return back()->with('success', $msg ?? 'Status bisnis diperbarui.');
    }
}
