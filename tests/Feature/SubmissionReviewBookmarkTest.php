<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\Business;
use App\Models\Category;
use App\Models\Region;
use App\Models\Review;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionReviewBookmarkTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_potential_and_admin_verifies_with_history(): void
    {
        $user = User::factory()->user()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $region = Region::factory()->create();

        $this->actingAs($user)->post(route('user.submissions.store'), [
            'title' => 'Sendang Geulis Kahuripan',
            'category_id' => $category->id,
            'region_id' => $region->id,
            'business_type' => Business::TYPE_TOURISM,
            'is_hidden_gem' => true,
            'description' => 'Mata air jernih alami di kawasan perbukitan Bandung Barat yang asri.',
            'address' => 'Ganjarsari, Cikalongwetan, Bandung Barat',
        ])->assertRedirect();

        $submission = Submission::query()->where('title', 'Sendang Geulis Kahuripan')->firstOrFail();
        $this->assertDatabaseHas('submission_histories', [
            'submission_id' => $submission->id,
            'to_status' => Submission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)->post(route('admin.submissions.status', $submission), [
            'status' => Submission::STATUS_APPROVED,
            'admin_notes' => 'Lokasi dan informasi terverifikasi valid.',
            'publish_business' => true,
        ])->assertSessionHas('success');

        $submission->refresh();
        $this->assertSame(Submission::STATUS_APPROVED, $submission->status);
        $this->assertNotNull($submission->business_id);
        $this->assertDatabaseHas('submission_histories', [
            'submission_id' => $submission->id,
            'from_status' => Submission::STATUS_PENDING,
            'to_status' => Submission::STATUS_APPROVED,
        ]);
    }

    public function test_user_can_create_one_review_per_business_and_owner_can_reply(): void
    {
        $owner = User::factory()->owner()->create();
        $user = User::factory()->user()->create();
        $business = Business::factory()->for($owner, 'owner')->create();

        $this->actingAs($user)->post(route('businesses.reviews.store', $business->slug), [
            'rating' => 5,
            'title' => 'Sangat Memuaskan',
            'comment' => 'Rasa kuliner sangat autentik dan tempatnya sangat nyaman.',
        ])->assertSessionHas('success');

        // Second review attempt by same user is blocked
        $this->actingAs($user)->post(route('businesses.reviews.store', $business->slug), [
            'rating' => 4,
            'comment' => 'Mencoba mengirim ulasan duplikat untuk tempat yang sama.',
        ])->assertSessionHas('error');

        $this->assertSame(1, Review::query()->where('business_id', $business->id)->count());
        $business->refresh();
        $this->assertEquals(5.0, $business->rating_avg);

        $review = Review::query()->firstOrFail();
        $this->actingAs($owner)->post(route('owner.reviews.reply', $review), [
            'reply' => 'Terima kasih sudah mampir, ditunggu kunjungan berikutnya!',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('review_replies', [
            'review_id' => $review->id,
            'user_id' => $owner->id,
        ]);
    }

    public function test_bookmark_toggles_without_duplicates(): void
    {
        $user = User::factory()->user()->create();
        $business = Business::factory()->create();

        $this->actingAs($user)->post(route('businesses.bookmark.toggle', $business->slug))->assertSessionHas('success');
        $this->assertSame(1, Bookmark::query()->where('user_id', $user->id)->where('business_id', $business->id)->count());

        $this->actingAs($user)->post(route('businesses.bookmark.toggle', $business->slug))->assertSessionHas('success');
        $this->assertSame(0, Bookmark::query()->where('user_id', $user->id)->where('business_id', $business->id)->count());
    }

    public function test_user_reviews_page_handles_soft_deleted_business_gracefully(): void
    {
        $owner = User::factory()->owner()->create();
        $user = User::factory()->user()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['name' => 'Warung Lama']);

        $this->actingAs($user)->post(route('businesses.reviews.store', $business->slug), [
            'rating' => 5,
            'comment' => 'Ulasan sebelum usaha dihapus oleh pengelola atau admin.',
        ])->assertSessionHas('success');

        $business->delete();

        $this->actingAs($user)->get(route('user.reviews.index'))
            ->assertOk()
            ->assertSee('Warung Lama')
            ->assertSee('Usaha telah dihapus')
            ->assertDontSee('Edit di Halaman Usaha');

        $this->actingAs($owner)->get(route('owner.reviews.index'))->assertOk();
    }
}
