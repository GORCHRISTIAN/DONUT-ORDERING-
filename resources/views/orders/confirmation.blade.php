@extends('layout')

@section('title', 'Order Confirmation')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Order Confirmed!</h1>
        <p class="text-gray-600 mb-8">Thank you for your order, {{ $order->customer_name }}!</p>
        
        <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left">
            <h2 class="text-xl font-bold mb-4">Order Details</h2>
            <p class="mb-2"><strong>Order ID:</strong> #{{ $order->id }}</p>
            <p class="mb-2"><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p class="mb-2"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            <p class="mb-4"><strong>Delivery Address:</strong> {{ $order->customer_address }}</p>
            
            <h3 class="font-bold mb-2">Items:</h3>
            @foreach($order->orderItems as $item)
            <div class="flex justify-between py-2 border-b">
                <span>{{ $item->donut->name }} x{{ $item->quantity }}</span>
                <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
            </div>
            @endforeach
            
            <div class="flex justify-between pt-4 text-xl font-bold">
                <span>Total:</span>
                <span class="text-pink-600">${{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>
        
        <a href="{{ route('donuts.index') }}" class="inline-block bg-pink-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-pink-700">
            Back to Shop
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Clear cart after successful order
localStorage.removeItem('cart');
updateCartCount();
</script>
@endsection