<?php

namespace Tests\Unit;

use App\Models\Business;
use PHPUnit\Framework\TestCase;

class PromotionServiceUnitTest extends TestCase
{
    public function test_whatsapp_url_formats_local_indonesian_number_to_international_prefix(): void
    {
        $business = new Business([
            'name' => 'Batik Nusantara',
            'whatsapp' => '0812-3456-7890',
        ]);

        $url = $business->whatsappUrl('Halo');

        $this->assertSame('https://wa.me/6281234567890?text=Halo', $url);
    }
}
