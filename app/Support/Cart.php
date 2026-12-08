<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Product;

/**
 * Session-based shopping cart: session('cart') = [product_id => quantity]
 */
final class Cart
{
    /** @return array<int, int> */
    public static function raw(): array
    {
        return session('cart', []);
    }

    public static function count(): int
    {
        return (int) array_sum(self::raw());
    }

    /** @return list<array{product: Product, quantity: int, subtotal: float}> */
    public static function items(): array
    {
        $raw = self::raw();
        if ($raw === []) {
            return [];
        }

        $products = Product::with('images')
            ->where('is_active', true)
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = [];
        foreach ($raw as $id => $quantity) {
            $product = $products->get($id);
            if ($product === null) {
                continue;
            }
            $items[] = [
                'product'  => $product,
                'quantity' => (int) $quantity,
                'subtotal' => (float) $product->price * (int) $quantity,
            ];
        }

        return $items;
    }

    /** @param list<array{subtotal: float}> $items */
    public static function total(array $items): float
    {
        return (float) array_sum(array_column($items, 'subtotal'));
    }
}
