@extends('layouts.app')

@section('title', 'Shopping Cart - ShopEasy')

@section('content')
<main class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Shopping Cart</h1>
        
        @if(!empty($cart) && count($cart) > 0)
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-6">
                    <!-- Cart Items -->
                    <div class="space-y-6">
                        @foreach($cart as $productId => $item)
                        <div class="flex items-center space-x-4 py-4 border-b border-gray-200" id="cart-item-{{ $productId }}">
                            <!-- Product Image -->
                            <div class="w-20 h-20 bg-gray-200 rounded flex items-center justify-center flex-shrink-0">
                                @if(isset($item['image']) && $item['image'])
                                    <img src="{{ $item['image'] }}" 
                                         alt="{{ $item['name'] }}" 
                                         class="w-full h-full object-cover rounded">
                                @else
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="flex-1">
                                <a href="{{ route('products.show', $item['slug'] ?? '#') }}" class="hover:text-blue-600">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $item['name'] }}</h3>
                                </a>
                                <p class="text-green-600 font-semibold mt-1">${{ number_format($item['price'], 2) }}</p>
                                <p class="text-sm text-gray-500 mt-1">SKU: {{ $item['id'] }}</p>
                            </div>

                            <!-- Quantity Controls -->
                            <div class="flex items-center space-x-3">
                                <button class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition duration-200 {{ $item['quantity'] <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}" 
                                        onclick="updateQuantity({{ $productId }}, -1)"
                                        {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 {{ $item['quantity'] <= 1 ? 'text-gray-400' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                </button>
                                
                                <span class="w-12 text-center font-semibold text-gray-800" id="quantity-{{ $productId }}">
                                    {{ $item['quantity'] }}
                                </span>
                                
                                <button class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-100 transition duration-200 {{ $item['quantity'] >= ($item['max_quantity'] ?? 10) ? 'opacity-50 cursor-not-allowed' : '' }}" 
                                        onclick="updateQuantity({{ $productId }}, 1)"
                                        {{ $item['quantity'] >= ($item['max_quantity'] ?? 10) ? 'disabled' : '' }}>
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Item Total -->
                            <div class="text-right">
                                <p class="text-lg font-semibold text-gray-800">
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </p>
                                <button class="text-red-600 hover:text-red-800 text-sm mt-1 transition duration-200" 
                                        onclick="removeItem({{ $productId }})">
                                    Remove
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Cart Summary -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg text-gray-600">Subtotal ({{ $totalItems }} items)</span>
                            <span class="text-lg font-semibold">${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg text-gray-600">Shipping</span>
                            <span class="text-lg font-semibold">
                                @if($total > 50)
                                    <span class="text-green-600">FREE</span>
                                @else
                                    $5.00
                                @endif
                            </span>
                        </div>
                        
                        <div class="flex justify-between items-center mb-6 text-xl">
                            <span class="font-semibold">Total</span>
                            <span class="font-bold text-gray-800">
                                ${{ number_format($total + ($total > 50 ? 0 : 5), 2) }}
                            </span>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                            <a href="{{ route('products.index') }}" 
                               class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-lg text-center font-semibold hover:bg-gray-300 transition duration-200">
                                Continue Shopping
                            </a>
                            
                            @if($total > 0)
                            <a href="{{ route('checkout.index') }}" 
                               class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg text-center font-semibold hover:bg-blue-700 transition duration-200">
                                Proceed to Checkout
                            </a>
                            @endif
                            
                            <button onclick="clearCart()" 
                                    class="flex-1 bg-red-600 text-white py-3 px-6 rounded-lg text-center font-semibold hover:bg-red-700 transition duration-200">
                                Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" 
                   class="bg-blue-600 text-white py-3 px-8 rounded-lg font-semibold hover:bg-blue-700 transition duration-200 inline-block">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</main>

<script>
// Show loading indicator
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading-overlay';
    loader.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    loader.innerHTML = `
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-4 text-gray-700">Processing...</p>
        </div>
    `;
    document.body.appendChild(loader);
}

// Hide loading indicator
function hideLoading() {
    const loader = document.getElementById('loading-overlay');
    if (loader) {
        loader.remove();
    }
}

// Update item quantity using form submission (since your controller expects redirect)
function updateQuantity(productId, change) {
    if (!productId) {
        alert('Invalid product ID');
        return;
    }

    const currentQuantity = parseInt(document.getElementById(`quantity-${productId}`).textContent);
    const newQuantity = currentQuantity + change;
    const maxQuantity = 10; // From your controller

    if (newQuantity < 1) {
        removeItem(productId);
        return;
    }

    if (newQuantity > maxQuantity) {
        alert(`Maximum quantity is ${maxQuantity}`);
        return;
    }

    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/cart/update/${productId}`;
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'PUT';
    
    const quantityField = document.createElement('input');
    quantityField.type = 'hidden';
    quantityField.name = 'quantity';
    quantityField.value = newQuantity;
    
    form.appendChild(csrfToken);
    form.appendChild(methodField);
    form.appendChild(quantityField);
    
    document.body.appendChild(form);
    form.submit();
}

// Remove item from cart using form submission
function removeItem(productId) {
    if (!productId) {
        alert('Invalid product ID');
        return;
    }

    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }

    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/cart/remove/${productId}`;
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';
    
    form.appendChild(csrfToken);
    form.appendChild(methodField);
    
    document.body.appendChild(form);
    form.submit();
}

// Clear entire cart
function clearCart() {
    if (!confirm('Are you sure you want to clear your entire cart?')) {
        return;
    }

    // Create a form and submit it
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/cart/clear';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    form.appendChild(csrfToken);
    document.body.appendChild(form);
    form.submit();
}

// Keyboard shortcuts
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        hideLoading();
    }
});
</script>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show success message
    const successMessage = "{{ session('success') }}";
    if (successMessage) {
        alert(successMessage);
    }
});
</script>
@endif

<style>
button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

button:disabled:hover {
    background-color: transparent;
    transform: none;
}

.hover\:bg-gray-100:hover:not(:disabled) {
    background-color: #f7fafc;
}
</style>
@endsection