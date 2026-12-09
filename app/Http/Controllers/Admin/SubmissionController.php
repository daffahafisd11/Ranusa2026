<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\BusinessOperatingHour;
use App\Models\Submission;
use App\Models\SubmissionHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Submission::query()
            ->with(['user', 'category', 'region'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $submissions = $query->paginate(12)->withQueryString();

        return view('admin.submissions.index', compact('submissions', 'status'));
    }

    public function show(Submission $submission): View
    {
        $submission->load(['user', 'category', 'region', 'reviewer', 'histories.actor', 'business']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function updateStatus(Request $request, Submission $submission): RedirectResponse
    {
        $this->authorize('review', $submission);

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Submission::STATUS_UNDER_REVIEW,
                Submission::STATUS_APPROVED,
                Submission::STATUS_REJECTED,
                Submission::STATUS_REVISION_REQUIRED,
            ])],
            'admin_notes' => ['nullable', 'string', 'max:1500'],
            'publish_business' => ['nullable', 'boolean'],
        ]);

        if (in_array($validated['status'], [Submission::STATUS_REJECTED, Submission::STATUS_REVISION_REQUIRED], true) && empty($validated['admin_notes'])) {
            return back()->withErrors(['admin_notes' => 'Alasan penolakan atau catatan revisi wajib diisi.']);
        }

        $previousStatus = $submission->status;

        DB::transaction(function () use ($request, $submission, $validated, $previousStatus) {
            $businessId = $submission->business_id;

            if ($validated['status'] === Submission::STATUS_APPROVED && ($validated['publish_business'] ?? true) && ! $businessId) {
                $business = Business::query()->create([
                    'user_id' => $submission->user_id,
                    'category_id' => $submission->category_id,
                    'region_id' => $submission->region_id,
                    'name' => $submission->title,
                    'slug' => Str::slug($submission->title) . '-' . Str::lower(Str::random(5)),
                    'business_type' => $submission->business_type,
                    'is_hidden_gem' => $submission->is_hidden_gem,
                    'short_description' => Str::limit($submission->description, 200),
                    'description' => $submission->description,
                    'local_story' => $submission->local_story,
                    'address' => $submission->address,
                    'latitude' => $submission->latitude,
                    'longitude' => $submission->longitude,
                    'whatsapp' => $submission->contact_whatsapp,
                    'cover_image' => $submission->cover_image,
                    'status' => Business::STATUS_APPROVED,
                    'is_active' => true,
                    'verified_at' => now(),
                    'verified_by' => $request->user()->id,
                ]);

                for ($day = 1; $day <= 7; $day++) {
                    BusinessOperatingHour::query()->create([
                        'business_id' => $business->id,
                        'day_of_week' => $day,
                        'open_time' => '08:00',
                        'close_time' => '20:00',
                        'is_closed' => false,
                    ]);
                }

                $businessId = $business->id;
            }

            $submission->update([
                'status' => $validated['status'],
                'admin_notes' => $validated['admin_notes'] ?? $submission->admin_notes,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'business_id' => $businessId,
            ]);

            SubmissionHistory::query()->create([
                'submission_id' => $submission->id,
                'actor_id' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $validated['status'],
                'note' => $validated['admin_notes'] ?: "Status diubah menjadi {$submission->statusLabel()}.",
            ]);
        });

        return back()->with('success', 'Status pengajuan berhasil diperbarui dan dicatat pada riwayat verifikasi.');
    }
}
