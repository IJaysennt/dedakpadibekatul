<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            $table->string('brand_name')->default('Dedak Padi Bekatul');
            $table->string('web_logo')->nullable();
            $table->string('hero_title');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_thumbnail')->nullable();

            $table->decimal('usd_rate', 12, 2)->default(16000);
            $table->string('delivery_area')->default('Banjarmasin');
            $table->string('shopee_url')->nullable();

            $table->string('phone')->default('083155825152');
            $table->string('email')->default('nusareach@gmail.com');
            $table->string('instagram')->default('nusareach');
            $table->text('address')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
