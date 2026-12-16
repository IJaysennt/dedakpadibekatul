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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('booking_trx_id')->unique();
            $table->string('name');
            $table->string('phone');
            $table->string('city');
            $table->text('address');
            $table->string('proof')->nullable();

            $table->enum('payment_method', ['cod', 'transfer'])->default('cod');
            $table->enum('currency', ['IDR', 'USD'])->default('IDR');
            $table->decimal('exchange_rate', 12, 2)->default(16000);
            $table->unsignedBigInteger('grand_total_amount');

            $table->boolean('is_paid')->default(false);
            $table->enum('status', ['pending', 'processing', 'delivering', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
