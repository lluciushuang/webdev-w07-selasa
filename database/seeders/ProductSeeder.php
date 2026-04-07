<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('products')->insert([
                'name' => 'Product ' . $i,
                'description' => 'Description ' . $i,
                'price' => 10000,
                'stock' => 10,
                'product_category_id' => rand(1, 3), 
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

