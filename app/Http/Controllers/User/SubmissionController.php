<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Category;
use App\Models\Region;
use App\Models\Submission;
use App\Models\SubmissionHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = $request->user()
            ->submissions()
            ->with(['category', 'region', 'histories'])
            ->latest()
            ->paginate(10);

        return view('user.submissions.index', compact('submissions'));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('user.submissions.create', compact('categories', 'regions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'business_type' => ['required', Rule::in([Business::TYPE_UMKM, Business::TYPE_CULINARY, Business::TYPE_TOURISM, Business::TYPE_CREATIVE])],
            'is_hidden_gem' => ['nullable', 'boolean'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'local_story' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('submissions', 'public');
        }

        $submission = DB::transaction(function () use ($request, $validated, $coverPath) {
            $submission = Submission::query()->create([
                'user_id' => $request->user()->id,
                'category_id' => $validated['category_id'],
                'region_id' => $validated['region_id'],
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
                'business_type' => $validated['business_type'],
                'is_hidden_gem' => (bool) ($validated['is_hidden_gem'] ?? false),
                'description' => $validated['description'],
                'local_story' => $validated['local_story'] ?? null,
                'address' => $validated['address'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'contact_whatsapp' => $validated['contact_whatsapp'] ?? null,
                'cover_image' => $coverPath,
                'status' => Submission::STATUS_PENDING,
            ]);

            SubmissionHistory::query()->create([
                'submission_id' => $submission->id,
                'actor_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => Submission::STATUS_PENDING,
                'note' => 'Pengajuan potensi lokal dikirimkan oleh pengguna.',
            ]);

            return $submission;
        });

        return redirect()->route('user.submissions.show', $submission)
            ->with('success', 'Pengajuan potensi lokal berhasil dikirim dan sedang menunggu peninjauan Admin.');
    }

    public function show(Submission $submission): View
    {
        $this->authorize('view', $submission);

        $submission->load(['category', 'region', 'reviewer', 'histories.actor', 'business']);

        return view('user.submissions.show', compact('submission'));
    }

    public function edit(Submission $submission): View
    {
        $this->authorize('update', $submission);

        $categories = Category::query()->active()->ordered()->get();
        $regions = Region::query()->orderBy('name')->get();

        return view('user.submissions.edit', compact('submission', 'categories', 'regions'));
    }

    public function update(Request $request, Submission $submission): RedirectResponse
    {
        $this->authorize('update', $submission);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:160'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'business_type' => ['required', Rule::in([Business::TYPE_UMKM, Business::TYPE_CULINARY, Business::TYPE_TOURISM, Business::TYPE_CREATIVE])],
            'is_hidden_gem' => ['nullable', 'boolean'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'local_story' => ['nullable', 'string', 'max:2000'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_whatsapp' => ['nullable', 'string', 'max:30'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        if ($request->hasFile('cover_image')) {
            if ($submission->cover_image && Storage::disk('public')->exists($submission->cover_image)) {
                Storage::disk('public')->delete($submission->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('submissions', 'public');
        }

        $previousStatus = $submission->status;
        $validated['is_hidden_gem'] = (bool) ($validated['is_hidden_gem'] ?? false);
        $validated['status'] = Submission::STATUS_PENDING;

        DB::transaction(function () use ($submission, $validated, $previousStatus, $request) {
            $submission->update($validated);

            SubmissionHistory::query()->create([
                'submission_id' => $submission->id,
                'actor_id' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => Submission::STATUS_PENDING,
                'note' => 'Pengajuan diperbarui oleh pengirim dan diajukan ulang untuk peninjauan.',
            ]);
        });

        return redirect()->route('user.submissions.show', $submission)
            ->with('success', 'Revisi pengajuan berhasil dikirim.');
    }
}
