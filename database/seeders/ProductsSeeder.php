<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            ['sku' => 'P-001', 'name' => 'Kopi Arabica', 'description' => 'Biji kopi pilihan', 'stock' => 50, 'price' => 50000, 'created_at' => now(), 'updated_at' => now()],
            ['sku' => 'P-002', 'name' => 'Gula Pasir', 'description' => 'Gula kualitas baik', 'stock' => 200, 'price' => 12000, 'created_at' => now(), 'updated_at' => now()],
            ['sku' => 'P-003', 'name' => 'Tepung Terigu', 'description' => 'Tepung serbaguna', 'stock' => 100, 'price' => 15000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
