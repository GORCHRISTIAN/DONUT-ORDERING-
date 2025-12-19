@extends('layout')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">🛒 Your Cart</h1>
    
    <div id="cart-items" class="bg-white rounded-lg shadow-md p-6 mb-6">
        <!-- Cart items will be loaded here by JavaScript -->
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center text-xl font-bold mb-4">
            <span>Total:</span>
            <span id="cart-total" class="text-pink-600">$0.00</span>
        </div>
        <a href="{{ route('checkout') }}" id="checkout-btn" class="block w-full bg-pink-600 text-white text-center py-3 rounded-lg font-bold hover:bg-pink-700">
            Proceed to Checkout
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartItems = document.getElementById('cart-items');
    const cartTotal = document.getElementById('cart-total');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="text-gray-600 text-center">Your cart is empty</p>';
        cartTotal.textContent = '$0.00';
        return;
    }
    
    let total = 0;
    let html = '';
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        html += `
            <div class="flex justify-between items-center border-b py-4">
                <div>
                    <h3 class="font-bold text-lg">${item.name}</h3>
                    <p class="text-gray-600">$${item.price.toFixed(2)} each</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <button onclick="updateQuantity(${index}, -1)" class="bg-gray-200 px-3 py-1 rounded">-</button>
                        <span class="font-bold">${item.quantity}</span>
                        <button onclick="updateQuantity(${index}, 1)" class="bg-gray-200 px-3 py-1 rounded">+</button>
                    </div>
                    <span class="font-bold w-20 text-right">$${itemTotal.toFixed(2)}</span>
                    <button onclick="removeItem(${index})" class="text-red-600 hover:text-red-800">🗑️</button>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    cartTotal.textContent = '$' + total.toFixed(2);
}

function updateQuantity(index, change) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart[index].quantity += change;
    
    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartCount();
}

loadCart();
</script>
@endsection