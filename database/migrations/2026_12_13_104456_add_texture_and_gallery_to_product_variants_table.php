<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('texture')->default('halus')->after('name'); // 'halus' atau 'kasar'
            $table->json('gallery')->nullable()->after('thumbnail');   // foto tambahan berbagai sudut
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['texture', 'gallery']);
        });
    }
};
