<?php

namespace Tests\Feature;

use App\Models\Business;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully_and_unapproved_businesses_are_hidden(): void
    {
        $approved = Business::factory()->hiddenGem()->create([
            'name' => 'Kopi Nusantara Approved',
            'status' => Business::STATUS_APPROVED,
            'is_active' => true,
        ]);

        $pending = Business::factory()->pending()->create([
            'name' => 'Rahasia Belum Disetujui',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('RANUSA');
        $this->get(route('explore.index'))->assertOk()->assertSee($approved->name)->assertDontSee($pending->name);
        $this->get(route('hidden-gems.index'))->assertOk()->assertSee($approved->name);
        $this->get(route('map.index'))->assertOk()->assertSee($approved->name)->assertDontSee($pending->name);
        $this->get(route('businesses.show', $approved->slug))->assertOk()->assertSee($approved->name);

        // Pending business must return 403 to guest
        $this->get(route('businesses.show', $pending->slug))->assertForbidden();
    }
}
