<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{

    public function place(User $user, array $items, string $shippingAddress): Order
    {
        return DB::transaction(function () use ($user, $items, $shippingAddress): Order {
            $order = $user->orders()->create([
                'shipping_address' => $shippingAddress,
                'total'            => 0,
                'status'           => Order::STATUS_PENDING,
            ]);

            $total = 0.0;

            foreach ($items as $row) {
                // Lock the row so two buyers cannot take the last unit at the same time
                $product = Product::query()->lockForUpdate()->find($row['product']->id);

                if ($product === null || ! $product->is_active || $product->stock < $row['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Not enough stock for {$row['product']->name}.",
                    ]);
                }

                $product->decrement('stock', $row['quantity']);

                $order->products()->attach($product->id, [
                    'quantity'   => $row['quantity'],
                    'unit_price' => $product->price,
                ]);

                $total += (float) $product->price * $row['quantity'];
            }

            $order->update(['total' => round($total, 2)]);

            return $order;
        });
    }
}