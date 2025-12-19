@extends('layout')

@section('title', 'Checkout')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">📦 Checkout</h1>
    
    <form action="{{ route('order.store') }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Full Name</label>
            <input type="text" name="customer_name" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Email</label>
            <input type="email" name="customer_email" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Phone</label>
            <input type="tel" name="customer_phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
        </div>
        
        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Delivery Address</label>
            <textarea name="customer_address" required rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2"></textarea>
        </div>
        
        <input type="hidden" name="cart_data" id="cart_data">
        
        <button type="submit" class="w-full bg-pink-600 text-white py-3 rounded-lg font-bold hover:bg-pink-700">
            Place Order
        </button>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const cart = localStorage.getItem('cart');
    document.getElementById('cart_data').value = cart;
});
</script>
@endsection