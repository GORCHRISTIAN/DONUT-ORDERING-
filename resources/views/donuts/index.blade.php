@extends('layout')

@section('title', 'Our Donuts')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">🍩 Our Delicious Donuts</h1>
    <p class="text-gray-600">Fresh donuts made daily!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($donuts as $donut)
    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img src="{{ $donut->image }}" alt="{{ $donut->name }}" class="w-full h-48 object-cover">
        <div class="p-4">
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $donut->name }}</h3>
            <p class="text-gray-600 text-sm mb-4">{{ $donut->description }}</p>
            <div class="flex justify-between items-center">
                <span class="text-2xl font-bold text-pink-600">${{ number_format($donut->price, 2) }}</span>
                <button onclick="addToCart({{ $donut->id }}, '{{ $donut->name }}', {{ $donut->price }})" 
                        class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">
                    Add to Cart
                </button>
            </div>
            <p class="text-sm text-gray-500 mt-2">Stock: {{ $donut->stock }}</p>
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
function addToCart(id, name, price) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ id, name, price, quantity: 1 });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    alert(name + ' added to cart!');
}
</script>
@endsection