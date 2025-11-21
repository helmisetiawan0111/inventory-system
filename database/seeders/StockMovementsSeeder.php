<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockMovementsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('stock_movements')->insert([
            ['product_id' => 1, 'type' => 'in', 'quantity' => 20, 'user_id' => null, 'note' => 'Initial restock', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 2, 'type' => 'in', 'quantity' => 100, 'user_id' => null, 'note' => 'Initial restock', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 3, 'type' => 'in', 'quantity' => 50, 'user_id' => null, 'note' => 'Initial restock', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
