<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Promotion;
use App\Models\PromotionPackage;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PromotionPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionAndMidtransWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_purchase_and_complete_simulation_promotion(): void
    {
        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['status' => Business::STATUS_APPROVED]);
        $package = PromotionPackage::factory()->create(['price' => 30000, 'duration_days' => 30]);

        $response = $this->actingAs($owner)->post(route('owner.promotions.checkout'), [
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'gateway' => Transaction::GATEWAY_SIMULATION,
            'title' => 'Promo Kemerdekaan UMKM',
            'discount_text' => 'Diskon 10%',
        ]);

        $transaction = Transaction::query()->firstOrFail();
        $response->assertRedirect(route('owner.transactions.show', $transaction));
        $this->assertTrue($transaction->is_simulation);
        $this->assertSame(Transaction::STATUS_PENDING, $transaction->status);

        $this->actingAs($owner)->post(route('owner.transactions.simulate', $transaction), [
            'outcome' => 'paid',
        ])->assertSessionHas('success');

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_PAID, $transaction->status);
        $this->assertDatabaseHas('promotions', [
            'transaction_id' => $transaction->id,
            'business_id' => $business->id,
            'status' => Promotion::STATUS_ACTIVE,
        ]);
    }

    public function test_midtrans_webhook_validates_signature_amount_and_is_idempotent(): void
    {
        config(['midtrans.server_key' => 'SB-Mid-server-TEST-KEY-123']);

        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['status' => Business::STATUS_APPROVED]);
        $package = PromotionPackage::factory()->create(['price' => 30000, 'duration_days' => 30]);

        $transaction = Transaction::query()->create([
            'order_id' => 'RANUSA-TEST-001',
            'user_id' => $owner->id,
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'amount' => 30000,
            'payment_gateway' => Transaction::GATEWAY_MIDTRANS_QRIS,
            'is_simulation' => false,
            'payment_method' => 'qris',
            'status' => Transaction::STATUS_PENDING,
        ]);

        $grossAmount = '30000.00';
        $statusCode = '200';

        // 1. Invalid signature must be rejected (403)
        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $transaction->order_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertStatus(403);

        $validSig = hash('sha512', $transaction->order_id . $statusCode . $grossAmount . 'SB-Mid-server-TEST-KEY-123');

        // 2. Nominal mismatch must be rejected (422)
        $mismatchSig = hash('sha512', $transaction->order_id . $statusCode . '10000.00' . 'SB-Mid-server-TEST-KEY-123');
        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $transaction->order_id,
            'status_code' => $statusCode,
            'gross_amount' => '10000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $mismatchSig,
        ])->assertStatus(422);

        // 3. Valid webhook activates transaction & promotion
        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $transaction->order_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $validSig,
        ])->assertStatus(200);

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_PAID, $transaction->status);
        $this->assertSame(1, Promotion::query()->where('transaction_id', $transaction->id)->count());

        // 4. Duplicate webhook must remain idempotent (still only 1 promotion)
        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $transaction->order_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $validSig,
        ])->assertStatus(200);

        $this->assertSame(1, Promotion::query()->where('transaction_id', $transaction->id)->count());
    }

    public function test_stale_promotions_are_expired_properly(): void
    {
        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create();
        $package = PromotionPackage::factory()->create();

        $promo = Promotion::query()->create([
            'business_id' => $business->id,
            'user_id' => $owner->id,
            'promotion_package_id' => $package->id,
            'title' => 'Expired Promo',
            'status' => Promotion::STATUS_ACTIVE,
            'starts_at' => now()->subDays(31),
            'ends_at' => now()->subDay(),
        ]);

        $count = app(PromotionPaymentService::class)->expireStalePromotions();

        $this->assertSame(1, $count);
        $promo->refresh();
        $this->assertSame(Promotion::STATUS_EXPIRED, $promo->status);
    }

    public function test_mismatched_midtrans_key_environment_returns_friendly_error_instead_of_500(): void
    {
        config([
            'midtrans.server_key' => 'Mid-server-production-key-example',
            'midtrans.client_key' => 'Mid-client-production-key-example',
            'midtrans.is_production' => false,
        ]);

        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['status' => Business::STATUS_APPROVED]);
        $package = PromotionPackage::factory()->create();

        $response = $this->actingAs($owner)->post(route('owner.promotions.checkout'), [
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'gateway' => Transaction::GATEWAY_MIDTRANS_QRIS,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertSame(0, Transaction::query()->count());
    }

    public function test_owner_can_pay_via_dbi_tech_qris_upload_proof_and_admin_verifies(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $owner = User::factory()->owner()->create();
        $admin = User::factory()->admin()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['status' => Business::STATUS_APPROVED]);
        $package = PromotionPackage::factory()->create(['price' => 30000, 'duration_days' => 30]);

        $this->actingAs($owner)->post(route('owner.promotions.checkout'), [
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'gateway' => Transaction::GATEWAY_QRIS_MANUAL,
        ])->assertRedirect();

        $transaction = Transaction::query()->firstOrFail();
        $this->assertSame(Transaction::GATEWAY_QRIS_MANUAL, $transaction->payment_gateway);
        $this->assertSame('images/qris-dbi-30000.jpg', $transaction->qris_url);
        $this->assertSame(30000, $transaction->amount);

        $this->actingAs($owner)->get(route('owner.transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Konfirmasi via WhatsApp Admin');

        $this->actingAs($owner)->post(route('owner.transactions.upload-proof', $transaction), [
            'payment_proof' => \Illuminate\Http\UploadedFile::fake()->image('bukti-qris.jpg'),
            'sender_name' => 'Bagus Santoso',
        ])->assertSessionHas('success');

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_WAITING_VERIFICATION, $transaction->status);
        $this->assertNotNull($transaction->payment_proof);

        $this->actingAs($admin)->get(route('admin.promotions.index'))
            ->assertOk()
            ->assertSee('pembayaran QRIS')
            ->assertDontSee('Semua Sumber Pembayaran');

        $this->actingAs($admin)->get(route('admin.promotions.index', [
            'date_from' => now()->addDay()->toDateString(),
            'date_to' => now()->addDays(2)->toDateString(),
        ]))->assertOk()->assertSee('Belum ada transaksi pada rentang tanggal ini.');

        $this->actingAs($admin)->post(route('admin.transactions.verify', $transaction), [
            'decision' => 'approve',
            'note' => 'Dana QRIS DBI TECH telah diterima.',
        ])->assertSessionHas('success');

        $transaction->refresh();
        $this->assertSame(Transaction::STATUS_PAID, $transaction->status);
        $this->assertDatabaseHas('promotions', [
            'transaction_id' => $transaction->id,
            'status' => Promotion::STATUS_ACTIVE,
        ]);

        $this->actingAs($owner)->get(route('owner.transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Cetak / Simpan Bukti Lunas');

        $this->actingAs($owner)
            ->getJson(route('owner.transactions.status', $transaction))
            ->assertOk()
            ->assertJson([
                'status' => Transaction::STATUS_PAID,
                'is_paid' => true,
                'promotion_active' => true,
            ]);

        $this->get('/halaman-tidak-ditemukan-ranusa')->assertNotFound()->assertSee('Halaman Tidak Ditemukan');

        $pkg12 = PromotionPackage::factory()->create(['price' => 12000]);
        $pkg35 = PromotionPackage::factory()->create(['price' => 35000]);
        $pkg75 = PromotionPackage::factory()->create(['price' => 75000]);
        $svc = app(PromotionPaymentService::class);
        $this->assertSame('images/qris-dbi-12000.jpg', $svc->createTransaction($owner, $business, $pkg12, Transaction::GATEWAY_QRIS_MANUAL)->qris_url);
        $this->assertSame('images/qris-dbi-35000.jpg', $svc->createTransaction($owner, $business, $pkg35, Transaction::GATEWAY_QRIS_MANUAL)->qris_url);
        $this->assertSame('images/qris-dbi-tech.jpg', $svc->createTransaction($owner, $business, $pkg75, Transaction::GATEWAY_QRIS_MANUAL)->qris_url);
    }

    public function test_owner_refresh_midtrans_session_rejects_non_midtrans_and_mismatched_keys(): void
    {
        $owner = User::factory()->owner()->create();
        $business = Business::factory()->for($owner, 'owner')->create(['status' => Business::STATUS_APPROVED]);
        $package = PromotionPackage::factory()->create();

        $manualTx = Transaction::query()->create([
            'order_id' => 'RANUSA-MANUAL-001',
            'user_id' => $owner->id,
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'amount' => $package->price,
            'payment_gateway' => Transaction::GATEWAY_QRIS_MANUAL,
            'is_simulation' => false,
            'payment_method' => 'qris',
            'status' => Transaction::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->post(route('owner.transactions.refresh-midtrans', $manualTx))
            ->assertRedirect()
            ->assertSessionHas('error');

        config([
            'midtrans.server_key' => 'Mid-server-production-key-example',
            'midtrans.client_key' => 'Mid-client-production-key-example',
            'midtrans.is_production' => false,
        ]);

        $midtransTx = Transaction::query()->create([
            'order_id' => 'RANUSA-MIDTRANS-001',
            'user_id' => $owner->id,
            'business_id' => $business->id,
            'promotion_package_id' => $package->id,
            'amount' => $package->price,
            'payment_gateway' => Transaction::GATEWAY_MIDTRANS_QRIS,
            'is_simulation' => false,
            'payment_method' => 'qris',
            'status' => Transaction::STATUS_PENDING,
            'snap_token' => 'old-token',
        ]);

        $this->actingAs($owner)
            ->post(route('owner.transactions.refresh-midtrans', $midtransTx))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_crud_and_soft_deleted_promoted_business_safety(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->owner()->create();
        $cat1 = \App\Models\Category::factory()->create(['name' => 'Kategori Satu', 'icon' => 'utensils']);
        $cat2 = \App\Models\Category::factory()->create(['name' => 'Kategori Dua']);
        $reg1 = \App\Models\Region::factory()->create(['name' => 'Wilayah Satu']);
        $reg2 = \App\Models\Region::factory()->create(['name' => 'Wilayah Dua']);

        // Update category without icon and with is_active unchecked
        $this->actingAs($admin)->put(route('admin.categories.update', $cat1), [
            'name' => 'Kategori Satu Revisi',
            'type' => 'culinary',
        ])->assertSessionHas('success');

        $cat1->refresh();
        $this->assertSame('utensils', $cat1->icon);
        $this->assertFalse($cat1->is_active);

        // Business attached to cat1 & reg1
        $business = Business::factory()->for($owner, 'owner')->create([
            'category_id' => $cat1->id,
            'region_id' => $reg1->id,
            'status' => Business::STATUS_APPROVED,
        ]);

        // Deleting category & region with existing business reassigns and succeeds
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $cat1))->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $cat1->id]);

        $this->actingAs($admin)->delete(route('admin.regions.destroy', $reg1))->assertSessionHas('success');
        $this->assertDatabaseMissing('regions', ['id' => $reg1->id]);

        $business->refresh();
        $this->assertSame($cat2->id, $business->category_id);
        $this->assertSame($reg2->id, $business->region_id);

        // Deleting an unused promotion package succeeds
        $unusedPkg = PromotionPackage::factory()->create(['name' => 'Paket Hapus']);
        $this->actingAs($admin)->get(route('admin.packages.index'))
            ->assertOk()
            ->assertSee('Hapus Paket');
        $this->actingAs($admin)->delete(route('admin.packages.destroy', $unusedPkg))->assertSessionHas('success');
        $this->assertDatabaseMissing('promotion_packages', ['id' => $unusedPkg->id]);

        // Soft-deleting a promoted business does not crash owner promotions or transaction pages
        $pkg = PromotionPackage::factory()->create();
        $tx = Transaction::query()->create([
            'order_id' => 'RANUSA-DELBIZ-01',
            'user_id' => $owner->id,
            'business_id' => $business->id,
            'promotion_package_id' => $pkg->id,
            'amount' => $pkg->price,
            'payment_gateway' => Transaction::GATEWAY_QRIS_MANUAL,
            'is_simulation' => false,
            'payment_method' => 'qris',
            'status' => Transaction::STATUS_PAID,
            'paid_at' => now(),
        ]);
        app(PromotionPaymentService::class)->activatePromotionFromTransaction($tx);
        $business->delete();

        $this->actingAs($owner)->get(route('owner.promotions.index'))
            ->assertOk()
            ->assertSee('Promosi')
            ->assertSee($business->name)
            ->assertSee('QRIS');

        $this->actingAs($owner)->get(route('owner.transactions.show', $tx))->assertOk();
        $this->get('/')->assertOk()->assertSee('RANUSA Team 2026');
    }
}
