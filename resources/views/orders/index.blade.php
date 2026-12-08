@extends('layouts.app')
@section('title', 'My orders')

@section('content')
<h1 class="h3 mb-4">My orders</h1>

@if ($orders->isEmpty())
    <p class="text-muted">You have not placed any orders yet. <a href="{{ route('shop.index') }}">Start shopping</a></p>
@else
    <div class="table-responsive">
        <table class="table bg-white shadow-sm align-middle">
            <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>${{ number_format((float) $order->total, 2) }}</td>
                    <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                    <td><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links('pagination::bootstrap-5') }}
@endif
@endsection
