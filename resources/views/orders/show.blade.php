@extends('admin.layout')

@section('title', 'Order Details')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Orders</a>
</div>

<h1 class="text-3xl font-bold mb-8">Order #{{ $order->id }}</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Customer Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Customer Information</h2>
        <div class="space-y-2">
            <p><strong>Name:</strong> {{ $order->customer_name }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            <p><strong>Address:</strong> {{ $order->customer_address }}</p>
        </div>
    </div>

    <!-- Order Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Order Information</h2>
        <div class="space-y-2">
            <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
            <p><strong>Status:</strong> <span class="px-2 py-1 rounded text-sm bg-yellow-100 text-yellow-800">{{ $order->status }}</span></p>
            <p><strong>Total Amount:</strong> <span class="text-2xl font-bold text-pink-600">${{ number_format($order->total_amount, 2) }}</span></p>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-4">Order Items</h2>
    <table class="w-full">
        <thead class="border-b">
            <tr>
                <th class="text-left py-2">Donut</th>
                <th class="text-left py-2">Price</th>
                <th class="text-left py-2">Quantity</th>
                <th class="text-left py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $item)
            <tr class="border-b">
                <td class="py-3">{{ $item->donut->name }}</td>
                <td class="py-3">${{ number_format($item->price, 2) }}</td>
                <td class="py-3">{{ $item->quantity }}</td>
                <td class="py-3 font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold">
                <td colspan="3" class="py-3 text-right">Total:</td>
                <td class="py-3 text-pink-600 text-xl">${{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection