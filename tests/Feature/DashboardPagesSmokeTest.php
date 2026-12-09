<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RanusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_owner_and_user_pages_render_without_errors(): void
    {
        $this->seed(RanusaDemoSeeder::class);

        $admin = User::query()->where('email', 'ranusa202611@gmail.com')->firstOrFail();
        $owner = User::query()->where('email', 'owner.ranusa@gmail.com')->firstOrFail();
        $user = User::query()->where('email', 'user.ranusa@gmail.com')->firstOrFail();

        $adminRoutes = [
            'admin.dashboard',
            'admin.businesses.index',
            'admin.submissions.index',
            'admin.reviews.index',
            'admin.reports.index',
            'admin.users.index',
            'admin.categories.index',
            'admin.regions.index',
            'admin.packages.index',
            'admin.promotions.index',
            'admin.settings.edit',
            'profile.edit',
        ];

        foreach ($adminRoutes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }

        $ownerRoutes = [
            'owner.dashboard',
            'owner.businesses.index',
            'owner.businesses.create',
            'owner.reviews.index',
            'owner.promotions.index',
            'owner.analytics.index',
            'profile.edit',
        ];

        foreach ($ownerRoutes as $routeName) {
            $this->actingAs($owner)->get(route($routeName))->assertOk();
        }

        $userRoutes = [
            'user.dashboard',
            'user.bookmarks.index',
            'user.reviews.index',
            'user.submissions.index',
            'user.submissions.create',
            'profile.edit',
        ];

        foreach ($userRoutes as $routeName) {
            $this->actingAs($user)->get(route($routeName))->assertOk();
        }
    }
}
