<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->when($request->filled('category'), fn ($q) => $q->whereHas(
                'category',
                fn ($c) => $c->where('slug', $request->string('category')->toString())
            ))
            ->when($request->filled('q'), fn ($q) => $q->where(
                'name',
                'like',
                '%' . addcslashes($request->string('q')->toString(), '%_\\') . '%'
            ))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('shop.index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('shop.show', ['product' => $product->load(['category', 'images'])]);
    }
}
