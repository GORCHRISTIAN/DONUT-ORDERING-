<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('donuts')->insert([
        [
            'name' => 'Glazed Donut',
            'description' => 'Classic glazed donut with sweet sugar coating',
            'price' => 1.50,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Chocolate Donut',
            'description' => 'Rich chocolate donut with chocolate frosting',
            'price' => 2.00,
            'stock' => 40,
            'image' => 'https://images.unsplash.com/photo-1626094309830-abbb0c99da4a?w=400',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Strawberry Donut',
            'description' => 'Sweet strawberry frosted donut with sprinkles',
            'price' => 2.25,
            'stock' => 35,
            'image' => 'https://images.unsplash.com/photo-1481391243133-f96216dcb5d2?w=400',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Boston Cream',
            'description' => 'Custard-filled donut topped with chocolate',
            'price' => 2.50,
            'stock' => 30,
            'image' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?w=400',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}
