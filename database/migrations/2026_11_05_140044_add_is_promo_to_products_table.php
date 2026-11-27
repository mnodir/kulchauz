<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'is_promo')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_promo')->default(false);
            });
        }
        if (! Schema::hasColumn('products', 'promo_price')) {
            Schema::table('products', function (Blueprint $table) {
                $table->unsignedInteger('promo_price')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'promo_price')) {
                $table->dropColumn('promo_price');
            }
            if (Schema::hasColumn('products', 'is_promo')) {
                $table->dropColumn('is_promo');
            }
        });
    }
};
