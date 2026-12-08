<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::items();

        return view('cart.index', ['items' => $items, 'total' => Cart::total($items)]);
    }

    public function add(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['quantity' => ['sometimes', 'integer', 'min:1', 'max:99']]);
        $quantity = (int) ($data['quantity'] ?? 1);

        if (! $product->is_active || $product->stock < 1) {
            return $this->respond($request, false, 'Sorry, this product is out of stock.', 422);
        }

        $cart = Cart::raw();
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $quantity, $product->stock);
        session(['cart' => $cart]);

        return $this->respond($request, true, "{$product->name} added to cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);
        $cart = Cart::raw();

        $quantity = (int) $data['quantity'];

        if ($quantity < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($quantity, max($product->stock, 1));
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = Cart::raw();
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item removed.');
    }

    private function respond(Request $request, bool $ok, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message, 'count' => Cart::count()], $status);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}