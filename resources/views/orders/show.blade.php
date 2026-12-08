@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<a href="{{ route('orders.index') }}" class="btn btn-link px-0">&larr; My orders</a>
<h1 class="h3 mb-1">Order #{{ $order->id }} <span class="badge bg-secondary fs-6">{{ $order->status }}</span></h1>
<p class="text-muted">Placed {{ $order->created_at->format('Y-m-d H:i') }} &middot; Ship to: {{ $order->shipping_address }}</p>

@include('orders._items')
@endsection
