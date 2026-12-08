@extends('layouts.app')
@section('title', 'Your cart')

@section('content')
<h1 class="h3 mb-4">Shopping cart</h1>

@if ($items === [])
    <p class="text-muted">Your cart is empty. <a href="{{ route('shop.index') }}">Continue shopping</a></p>
@else
    <div class="table-responsive">
        <table class="table align-middle bg-white shadow-sm">
            <thead><tr><th>Product</th><th>Price</th><th style="width:170px">Quantity</th><th>Subtotal</th><th></th></tr></thead>
            <tbody>
            @foreach ($items as $row)
                <tr>
                    <td><a href="{{ route('shop.show', $row['product']->slug) }}" class="text-decoration-none">{{ $row['product']->name }}</a></td>
                    <td>${{ number_format((float) $row['product']->price, 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.update', $row['product']) }}" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $row['quantity'] }}" min="0" max="{{ $row['product']->stock }}" class="form-control form-control-sm">
                            <button class="btn btn-sm btn-outline-secondary">Update</button>
                        </form>
                    </td>
                    <td>${{ number_format($row['subtotal'], 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $row['product']) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr><th colspan="3" class="text-end">Total</th><th colspan="2">${{ number_format($total, 2) }}</th></tr></tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">Continue shopping</a>
        <a href="{{ route('checkout.create') }}" class="btn btn-success">Proceed to checkout</a>
    </div>
@endif
@endsection
