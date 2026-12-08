<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Support\Slug;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{

    public function save(array $data, array $images = [], ?Product $product = null): Product
    {
        return DB::transaction(function () use ($data, $images, $product): Product {
            $attributes = Arr::except($data, ['images']);
            $product ??= new Product();

            if (! $product->exists || $product->name !== $attributes['name']) {
                $attributes['slug'] = Slug::unique(Product::class, $attributes['name'], $product->id);
            }

            $product->fill($attributes)->save();

            foreach ($images as $file) {
                $product->images()->create(['path' => $file->store('products', 'public')]);
            }

            return $product;
        });
    }

    public function delete(Product $product): void
    {
        $paths = $product->images()->pluck('path')->all();

        DB::transaction(fn () => $product->delete()); // product_images rows cascade

        Storage::disk('public')->delete($paths);
    }
}