@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<h1 class="h3 mb-4">Checkout</h1>

<div class="row g-4">
    <div class="col-md-7">
        <form method="POST" action="{{ route('checkout.store') }}" class="card card-body shadow-sm">
            @csrf
            <p class="mb-3 text-muted">Ordering as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})</p>
            <div class="mb-3">
                <label class="form-label">Shipping address</label>
                <textarea name="shipping_address" rows="3" class="form-control @error('shipping_address') is-invalid @enderror" required>{{ old('shipping_address') }}</textarea>
                @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-success">Place order</button>
        </form>
    </div>

    <div class="col-md-5">
        <div class="card card-body shadow-sm">
            <h2 class="h5">Order summary</h2>
            <ul class="list-group list-group-flush mb-3">
                @foreach ($items as $row)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $row['product']->name }} &times; {{ $row['quantity'] }}</span>
                        <span>${{ number_format($row['subtotal'], 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>${{ number_format($total, 2) }}</span></div>
        </div>
    </div>
</div>
@endsection
