<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'name'        => $name,
            'slug'        => Str::slug($name) . '-' . Str::lower(Str::random(5)),
            'description' => fake()->sentence(12),
            'price'       => fake()->randomFloat(2, 5, 200),
            'stock'       => fake()->numberBetween(5, 50),
            'is_active'   => true,
        ];
    }
}
