<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'branch_name')) {
                $table->string('branch_name')->nullable()->after('longitude');
            }
            if (! Schema::hasColumn('orders', 'distance_km')) {
                $table->decimal('distance_km', 8, 2)->nullable()->after('branch_name');
            }
            if (! Schema::hasColumn('orders', 'courier_pay')) {
                $table->decimal('courier_pay', 12, 2)->nullable()->after('distance_km');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['branch_name', 'distance_km', 'courier_pay']);
        });
    }
};
