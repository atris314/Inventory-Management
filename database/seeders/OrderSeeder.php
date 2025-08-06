<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = [
            [
                'company_name' => 'شرکت الف',
                'order_type' => '0',
                'order_date' => now()->subDays(3),
                'status' => '0',
            ],
            [
                'company_name' => 'شرکت ب',
                'order_type' => '1',
                'order_date' => now()->subDays(2),
                'status' => '1',
            ],
            [
                'company_name' => 'شرکت ج',
                'order_type' => '0',
                'order_date' => now()->subDay(),
                'status' => '2',
            ],
        ];

        foreach ($orders as $data) {
            $order = Order::create($data);

            $products = Product::inRandomOrder()->take(2)->get();

            foreach ($products as $product) {
                $order->products()->attach($product->id, [
                    'quantity' => rand(1, 5)
                ]);
            }
        }
    }
}
