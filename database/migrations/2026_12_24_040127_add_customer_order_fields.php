<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('orders', 'pickup_branch')) {
                $table->string('pickup_branch', 40)->nullable()->after('delivery_type');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'courier_lat')) {
                $table->decimal('courier_lat', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('users', 'courier_lng')) {
                $table->decimal('courier_lng', 10, 7)->nullable();
            }
            if (! Schema::hasColumn('users', 'courier_located_at')) {
                $table->timestamp('courier_located_at')->nullable();
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'product_set_id')) {
                $table->unsignedBigInteger('product_set_id')->nullable()->after('product_id');
            }
        });

        if (! Schema::hasTable('product_sets')) {
            Schema::create('product_sets', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('name_ru')->nullable();
                $table->string('name_en')->nullable();
                $table->text('description')->nullable();
                $table->decimal('price', 12, 2);
                $table->string('image')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('product_set_items')) {
            Schema::create('product_set_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_set_id')->constrained('product_sets')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->unsignedSmallInteger('quantity')->default(1);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_reviews')) {
            Schema::create('order_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedTinyInteger('rating');
                $table->string('comment', 500)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_reviews');
        Schema::dropIfExists('product_set_items');
        Schema::dropIfExists('product_sets');

        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'product_set_id')) {
                $table->dropColumn('product_set_id');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['courier_lat', 'courier_lng', 'courier_located_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('orders', 'pickup_branch')) {
                $table->dropColumn('pickup_branch');
            }
        });
    }
};
