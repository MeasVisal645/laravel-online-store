@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('shop.index') }}" class="btn btn-link px-0">&larr; Back to shop</a>

<div class="row g-4 mt-1">
    <div class="col-md-6">
        <img src="{{ $product->cover_url }}" class="img-fluid rounded shadow-sm mb-2" alt="{{ $product->name }}">
        <div class="d-flex gap-2 flex-wrap">
            @foreach ($product->images->skip(1) as $image)
                <img src="{{ $image->url() }}" class="rounded" style="height:80px" alt="{{ $product->name }}">
            @endforeach
        </div>
    </div>
    <div class="col-md-6">
        <small class="text-muted">{{ $product->category->name }}</small>
        <h1 class="h2">{{ $product->name }}</h1>
        <p class="display-6 fw-bold">${{ number_format((float) $product->price, 2) }}</p>
        <p>{!! nl2br(e($product->description)) !!}</p>
        <p class="text-muted">{{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}</p>

        <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2 js-add-to-cart" style="max-width:280px">
            @csrf
            <input type="number" name="quantity" value="1" min="1" max="{{ max($product->stock, 1) }}" class="form-control">
            <button class="btn btn-primary" {{ $product->stock < 1 ? 'disabled' : '' }}>Add to cart</button>
        </form>
    </div>
</div>
@endsection
