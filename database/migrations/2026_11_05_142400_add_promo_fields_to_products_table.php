<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'promo_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('promo_price')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'promo_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('promo_price');
            });
        }
    }
};
