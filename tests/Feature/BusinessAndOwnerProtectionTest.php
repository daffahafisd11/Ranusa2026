<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\BusinessPhoto;
use App\Models\BusinessProduct;
use App\Models\Category;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessAndOwnerProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_business_and_it_starts_pending(): void
    {
        $owner = User::factory()->owner()->create();
        $category = Category::factory()->create();
        $region = Region::factory()->create();

        $response = $this->actingAs($owner)->post(route('owner.businesses.store'), [
            'name' => 'Warung Sate Klathak Pak Bari',
            'category_id' => $category->id,
            'region_id' => $region->id,
            'business_type' => Business::TYPE_CULINARY,
            'short_description' => 'Sate kambing muda dengan jeruji besi khas Bantul.',
            'description' => 'Sate klathak khas Bantul yang dibumbui garam dan merica dengan kuah gulai hangat.',
            'address' => 'Pasar Wonokromo, Pleret, Bantul',
            'latitude' => -7.8742,
            'longitude' => 110.3912,
        ]);

        $business = Business::query()->where('name', 'Warung Sate Klathak Pak Bari')->firstOrFail();
        $response->assertRedirect(route('owner.businesses.edit', $business));
        $this->assertSame(Business::STATUS_PENDING, $business->status);
        $this->assertSame($owner->id, $business->user_id);
    }

    public function test_owner_cannot_modify_another_owners_business_or_approve_own_business(): void
    {
        $ownerA = User::factory()->owner()->create();
        $ownerB = User::factory()->owner()->create();
        $businessA = Business::factory()->for($ownerA, 'owner')->create();

        $this->actingAs($ownerB)
            ->get(route('owner.businesses.edit', $businessA))
            ->assertForbidden();

        $this->actingAs($ownerB)
            ->put(route('owner.businesses.update', $businessA), [
                'name' => 'Hijacked Name',
                'category_id' => $businessA->category_id,
                'region_id' => $businessA->region_id,
                'business_type' => $businessA->business_type,
                'short_description' => 'Hijacked',
                'description' => 'Hijacked long description text here.',
                'address' => 'Anywhere',
            ])
            ->assertForbidden();

        // Owner A cannot access admin verify endpoint
        $this->actingAs($ownerA)
            ->post(route('admin.businesses.verify', $businessA), ['action' => 'approve'])
            ->assertForbidden();
    }

    public function test_free_owner_photo_and_product_limits_are_enforced(): void
    {
        Storage::fake('public');

        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create();

        for ($i = 1; $i <= 5; $i++) {
            BusinessPhoto::query()->create([
                'business_id' => $business->id,
                'path' => "businesses/photos/sample-{$i}.jpg",
                'sort_order' => $i,
            ]);
        }

        $photoResponse = $this->actingAs($owner)->post(route('owner.businesses.photos.store', $business), [
            'photo' => UploadedFile::fake()->image('extra.jpg'),
        ]);
        $photoResponse->assertSessionHas('error');
        $this->assertSame(5, $business->photos()->count());

        for ($i = 1; $i <= 10; $i++) {
            BusinessProduct::query()->create([
                'business_id' => $business->id,
                'name' => "Produk {$i}",
                'price' => 15000,
                'sort_order' => $i,
            ]);
        }

        $productResponse = $this->actingAs($owner)->post(route('owner.businesses.products.store', $business), [
            'name' => 'Produk ke-11',
            'price' => 20000,
        ]);
        $productResponse->assertSessionHas('error');
        $this->assertSame(10, $business->products()->count());
    }
}
