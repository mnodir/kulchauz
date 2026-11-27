<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('orders', 'latitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('latitude', 10, 7)->nullable();
            });
        }
        if (! Schema::hasColumn('orders', 'longitude')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('longitude', 10, 7)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'longitude')) {
                $table->dropColumn('longitude');
            }
            if (Schema::hasColumn('orders', 'latitude')) {
                $table->dropColumn('latitude');
            }
        });
    }
};
