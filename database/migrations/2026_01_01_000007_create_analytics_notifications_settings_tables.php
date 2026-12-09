<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->string('referer', 255)->nullable();
            $table->date('viewed_date')->index();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['business_id', 'viewed_date']);
        });

        Schema::create('business_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('businesses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('click_type', 30)->index(); // whatsapp, location, website, instagram
            $table->string('ip_address', 45)->nullable();
            $table->date('clicked_date')->index();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['business_id', 'click_type', 'clicked_date']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->text('value')->nullable();
            $table->string('group', 60)->default('general')->index();
            $table->string('type', 30)->default('text');
            $table->string('label', 140)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('business_clicks');
        Schema::dropIfExists('business_views');
    }
};
