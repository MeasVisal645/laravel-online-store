@extends('layouts.app')
@section('title', 'Shop')

@section('content')
<div class="row">
    <aside class="col-md-3 mb-4">
        <div class="list-group">
            <a href="{{ route('shop.index', array_filter(['q' => request('q')])) }}"
               class="list-group-item list-group-item-action {{ request('category') ? '' : 'active' }}">All products</a>
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', array_filter(['category' => $category->slug, 'q' => request('q')])) }}"
                   class="list-group-item list-group-item-action {{ request('category') === $category->slug ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </aside>

    <section class="col-md-9">
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ $product->cover_url }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body d-flex flex-column">
                            <small class="text-muted">{{ $product->category->name }}</small>
                            <h5 class="card-title h6">
                                <a class="text-decoration-none text-dark" href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                            </h5>
                            <p class="fw-bold mb-3">${{ number_format((float) $product->price, 2) }}</p>

                            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto js-add-to-cart">
                                @csrf
                                <button class="btn btn-primary w-100" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    {{ $product->stock < 1 ? 'Out of stock' : 'Add to cart' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No products found.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    </section>
</div>
@endsection
