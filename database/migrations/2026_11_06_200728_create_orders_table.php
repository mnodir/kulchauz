<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Buyurtma raqami
            $table->string('order_number')->unique();

            // Mijoz ma'lumotlari
            $table->string('customer_name');
            $table->string('customer_phone');

            // Yetkazib berish manzili
            $table->text('address')->nullable();
            $table->text('note')->nullable();

            // Xarita koordinatalari
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Buyurtma summalari
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            // Yetkazib berish yoki olib ketish
            $table->string('delivery_type')->default('delivery');

            // To'lov turi
            $table->string('payment_method')->default('cash');

            // Buyurtma holati
            $table->string('status')->default('new');

            // Kuryer
            $table->foreignId('courier_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
