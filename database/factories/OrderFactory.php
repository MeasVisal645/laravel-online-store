<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id'          => User::factory(),
            'shipping_address' => fake()->address(),
            'total'            => fake()->randomFloat(2, 10, 300),
            'status'           => Order::STATUS_PENDING,
        ];
    }
}
