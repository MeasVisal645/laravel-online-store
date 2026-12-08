<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts (password for both: "password")
        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@store.com']);
        User::factory()->create(['name' => 'Demo Customer', 'email' => 'user@store.com']);

        $catalog = [
            'Electronics' => [
                ['Wireless Headphones', 59.99, 'Over-ear Bluetooth headphones with 30h battery.'],
                ['Smart Watch', 129.00, 'Fitness tracking, heart-rate monitor, water resistant.'],
                ['Portable Speaker', 39.50, 'Compact speaker with deep bass.'],
                ['Power Bank 20000mAh', 29.90, 'Fast-charging power bank with two USB ports.'],
            ],
            'Clothing' => [
                ['Classic T-Shirt', 14.99, '100% cotton, available in many colours.'],
                ['Denim Jacket', 69.00, 'Timeless denim jacket with a relaxed fit.'],
                ['Running Shoes', 84.90, 'Lightweight and breathable daily trainers.'],
                ['Wool Beanie', 12.50, 'Warm knitted beanie.'],
            ],
            'Home' => [
                ['Ceramic Mug Set', 24.00, 'Set of 4 handmade ceramic mugs.'],
                ['LED Desk Lamp', 32.75, 'Adjustable brightness and colour temperature.'],
                ['Throw Blanket', 27.40, 'Soft knitted blanket for the sofa.'],
                ['Scented Candle', 9.99, 'Hand-poured soy wax candle.'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName)]);

            foreach ($products as [$name, $price, $description]) {
                Product::create([
                    'category_id' => $category->id,
                    'name'        => $name,
                    'slug'        => Str::slug($name),
                    'description' => $description,
                    'price'       => $price,
                    'stock'       => random_int(5, 50),
                    'is_active'   => true,
                ]);
            }
        }
    }
}