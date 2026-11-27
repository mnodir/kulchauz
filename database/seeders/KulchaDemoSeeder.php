<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KulchaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/kulcha_seed.json');
        if (! is_file($path)) {
            return;
        }

        $data = json_decode((string) file_get_contents($path), true);
        if (! is_array($data)) {
            return;
        }

        // Seed categories only if empty
        if (Schema::hasTable('categories') && DB::table('categories')->count() === 0) {
            $cols = Schema::getColumnListing('categories');
            foreach ($data['categories'] ?? [] as $row) {
                $filtered = array_intersect_key($row, array_flip($cols));
                DB::table('categories')->insert($filtered);
            }
        }

        // Seed products only if empty
        if (Schema::hasTable('products') && DB::table('products')->count() === 0) {
            $cols = Schema::getColumnListing('products');
            foreach ($data['products'] ?? [] as $row) {
                $filtered = array_intersect_key($row, array_flip($cols));
                DB::table('products')->insert($filtered);
            }
        }

        // Ensure admin and courier accounts exist (preserve IDs when users table is empty so courier_id matches orders)
        if (Schema::hasTable('users')) {
            $cols = Schema::getColumnListing('users');
            $emptyUsers = DB::table('users')->count() === 0;
            foreach ($data['users'] ?? [] as $row) {
                $email = $row['email'] ?? null;
                if (! $email || DB::table('users')->where('email', $email)->exists()) {
                    continue;
                }
                $filtered = array_intersect_key($row, array_flip($cols));
                if (! $emptyUsers) {
                    unset($filtered['id']);
                }
                DB::table('users')->insert($filtered);
            }
        }

        // Seed existing orders & order items only if orders table is empty
        if (Schema::hasTable('orders') && DB::table('orders')->count() === 0) {
            $oCols = Schema::getColumnListing('orders');
            foreach ($data['orders'] ?? [] as $row) {
                $filtered = array_intersect_key($row, array_flip($oCols));
                DB::table('orders')->insert($filtered);
            }
        }

        if (Schema::hasTable('order_items') && DB::table('order_items')->count() === 0) {
            $iCols = Schema::getColumnListing('order_items');
            foreach ($data['order_items'] ?? [] as $row) {
                $filtered = array_intersect_key($row, array_flip($iCols));
                DB::table('order_items')->insert($filtered);
            }
        }
    }
}
