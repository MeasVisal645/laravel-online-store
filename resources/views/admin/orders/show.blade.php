@extends('layouts.app')
@section('title', 'Admin · Order #' . $order->id)

@section('content')
@include('admin._nav')
<h1 class="h3 mb-1">Order #{{ $order->id }}</h1>
<p class="text-muted">
    {{ $order->user->name }} ({{ $order->user->email }}) &middot; {{ $order->created_at->format('Y-m-d H:i') }}<br>
    Ship to: {{ $order->shipping_address }}
</p>

<form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-2 mb-4" style="max-width:320px">
    @csrf @method('PATCH')
    <select name="status" class="form-select">
        @foreach (\App\Models\Order::STATUSES as $status)
            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Update</button>
</form>

@include('orders._items')
@endsection
