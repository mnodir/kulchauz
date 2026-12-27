<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('courier_name');
            $table->unsignedInteger('orders_count');
            $table->unsignedBigInteger('cash_collected');
            $table->unsignedBigInteger('courier_pay');
            $table->bigInteger('balance');
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('courier_settlement_id')->nullable()->constrained('courier_settlements')->nullOnDelete();
            $table->boolean('courier_settled')->default(false);
        });

        // Orders completed before this feature are treated as already settled.
        DB::table('orders')->where('status', 'completed')->whereNotNull('courier_id')->update(['courier_settled' => true]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_settlement_id');
            $table->dropColumn('courier_settled');
        });

        Schema::dropIfExists('courier_settlements');
    }
};
