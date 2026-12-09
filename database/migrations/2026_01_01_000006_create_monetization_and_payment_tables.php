<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotion_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price')->default(30000);
            $table->unsignedInteger('duration_days')->default(30);
            $table->unsignedInteger('max_photos')->default(20);
            $table->unsignedInteger('max_products')->default(50);
            $table->boolean('includes_featured')->default(true);
            $table->boolean('includes_spotlight')->default(true);
            $table->boolean('includes_promo_campaign')->default(true);
            $table->boolean('includes_advanced_analytics')->default(true);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 80)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('promotion_package_id')->constrained('promotion_packages')->restrictOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('payment_gateway', 40)->default('midtrans_qris')->index(); // midtrans_qris, simulation
            $table->boolean('is_simulation')->default(false)->index();
            $table->string('payment_method', 40)->default('qris');
            $table->string('status', 30)->default('pending')->index(); // pending, paid, expired, failed, cancelled
            $table->string('snap_token')->nullable();
            $table->string('snap_redirect_url')->nullable();
            $table->text('qris_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->json('payload_snapshot')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['business_id', 'status']);
        });

        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('promotion_package_id')->constrained('promotion_packages')->restrictOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('title', 140)->nullable();
            $table->string('promo_badge', 40)->default('Sponsored');
            $table->string('discount_text', 120)->nullable();
            $table->text('promo_description')->nullable();
            $table->text('terms_conditions')->nullable();
            $table->string('banner_image')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_spotlight')->default(true);
            $table->string('status', 30)->default('pending')->index(); // pending, active, expired, cancelled
            $table->timestamp('starts_at')->nullable()->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->timestamps();

            $table->index(['business_id', 'status', 'ends_at']);
        });

        Schema::create('payment_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('order_id', 80)->index();
            $table->string('transaction_status', 60)->nullable();
            $table->string('fraud_status', 40)->nullable();
            $table->string('payment_type', 40)->nullable();
            $table->string('gross_amount', 40)->nullable();
            $table->string('signature_key', 255)->nullable();
            $table->boolean('is_signature_valid')->default(false);
            $table->boolean('is_processed')->default(false);
            $table->json('raw_payload');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_notifications');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('promotion_packages');
    }
};
