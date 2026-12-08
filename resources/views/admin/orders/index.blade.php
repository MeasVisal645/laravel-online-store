@extends('layouts.app')
@section('title', 'Admin · Orders')

@section('content')
@include('admin._nav')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Orders</h1>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach (\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="table-responsive">
    <table class="table bg-white shadow-sm align-middle">
        <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>${{ number_format((float) $order->total, 2) }}</td>
                <td><span class="badge bg-secondary">{{ $order->status }}</span></td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">No orders.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $orders->links('pagination::bootstrap-5') }}
@endsection
