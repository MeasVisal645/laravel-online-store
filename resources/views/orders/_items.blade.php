<div class="table-responsive">
    <table class="table align-middle bg-white shadow-sm">
        <thead>
            <tr><th>Product</th><th class="text-end">Unit price</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr>
        </thead>
        <tbody>
        @foreach ($order->products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td class="text-end">${{ number_format((float) $product->pivot->unit_price, 2) }}</td>
                <td class="text-end">{{ $product->pivot->quantity }}</td>
                <td class="text-end">${{ number_format((float) $product->pivot->unit_price * $product->pivot->quantity, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot><tr><th colspan="3" class="text-end">Total</th><th class="text-end">${{ number_format((float) $order->total, 2) }}</th></tr></tfoot>
    </table>
</div>
