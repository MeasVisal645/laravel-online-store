<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\OrderService;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items === []) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.create', ['items' => $items, 'total' => Cart::total($items)]);
    }

    public function store(CheckoutRequest $request, OrderService $orders): RedirectResponse
    {
        $items = Cart::items();

        if ($items === []) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        $order = $orders->place($request->user(), $items, $request->validated('shipping_address'));

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', "Thank you! Order #{$order->id} has been placed.");
    }
}
