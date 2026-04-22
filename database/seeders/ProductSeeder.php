<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // Ambil user pertama

        if ($user) {
            $products = [
                ['name' => 'Laptop', 'price' => 15000000, 'stock' => 5],
                ['name' => 'Mouse Gaming', 'price' => 250000, 'stock' => 20],
                ['name' => 'Keyboard Mechanical', 'price' => 800000, 'stock' => 15],
                ['name' => 'Monitor 24"', 'price' => 2500000, 'stock' => 8],
                ['name' => 'Headset', 'price' => 350000, 'stock' => 30],
            ];

            foreach ($products as $product) {
                Product::create([
                    'user_id' => $user->id,
                    'name' => $product['name'],
                    'description' => 'Deskripsi untuk ' . $product['name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]);
            }
        }
    }
}
