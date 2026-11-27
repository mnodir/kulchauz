<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->index('status', 'idx_orders_status');
            $table->index('created_at', 'idx_orders_created_at');
            $table->index(['status', 'created_at'], 'idx_orders_status_created');
            $table->index('courier_id', 'idx_orders_courier_id');
            $table->index('customer_phone', 'idx_orders_customer_phone');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index('order_id', 'idx_order_items_order_id');
            $table->index('product_id', 'idx_order_items_product_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('category_id', 'idx_products_category_id');
            $table->index('is_promo', 'idx_products_is_promo');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('is_courier', 'idx_users_is_courier');
            $table->index('is_admin', 'idx_users_is_admin');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('idx_orders_status');
            $table->dropIndex('idx_orders_created_at');
            $table->dropIndex('idx_orders_status_created');
            $table->dropIndex('idx_orders_courier_id');
            $table->dropIndex('idx_orders_customer_phone');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('idx_order_items_order_id');
            $table->dropIndex('idx_order_items_product_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_category_id');
            $table->dropIndex('idx_products_is_promo');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_is_courier');
            $table->dropIndex('idx_users_is_admin');
        });
    }
};
