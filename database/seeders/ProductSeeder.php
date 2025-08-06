<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'محصول 1',
                'code' => 'TV001',
                'weight' => 12.5,
                'type' => '1',
                'origin_country' => 'Japan',
                'destination_country' => 'Iran',
            ],
            [
                'name' => 'محصول 2',
                'code' => 'FR002',
                'weight' => 80.0,
                'type' => '0',
                'origin_country' => 'Germany',
                'destination_country' => 'Iran',
            ],
            [
                'name' => 'محصول 3',
                'code' => 'BK003',
                'weight' => 1.2,
                'type' => '1',
                'origin_country' => 'France',
                'destination_country' => 'Iran',
            ],
        ]);
    }
}
