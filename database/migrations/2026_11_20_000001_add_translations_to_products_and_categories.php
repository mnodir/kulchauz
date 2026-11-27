<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('name_ru')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_ru');
            $table->text('description_ru')->nullable()->after('description');
            $table->text('description_en')->nullable()->after('description_ru');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_ru')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_ru');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_ru', 'name_en', 'description_ru', 'description_en']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_ru', 'name_en']);
        });
    }
};
