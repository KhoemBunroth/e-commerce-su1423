@extends('layouts.app')

@section('title', 'ShopEasy - Your One-Stop Shopping Destination')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-purple-700 text-white py-24 overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"2\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="text-center">
                <h1 class="text-6xl font-bold mb-6 animate-fade-in-up">
                    Welcome to <span class="text-yellow-300">ShopEasy</span>
                </h1>
                <p class="text-xl mb-8 opacity-90 max-w-2xl mx-auto leading-relaxed">
                    Discover amazing products at unbeatable prices. Your perfect shopping experience starts here.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('products.index') }}" 
                       class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i>
                        Start Shopping
                    </a>
                    <a href="#categories" 
                       class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300 transform hover:scale-105">
                        Explore Categories
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-yellow-300 rounded-full opacity-20 animate-bounce"></div>
        <div class="absolute bottom-10 right-10 w-16 h-16 bg-pink-300 rounded-full opacity-30 animate-pulse"></div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalProducts ?? '90+' }}</div>
                    <div class="text-gray-600">Products</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-green-600 mb-2">{{ $categories->count() }}+</div>
                    <div class="text-gray-600">Categories</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">24/7</div>
                    <div class="text-gray-600">Support</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-bold text-orange-600 mb-2">100%</div>
                    <div class="text-gray-600">Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section id="categories" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Shop by Category</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Explore our wide range of categories and find exactly what you're looking for
                </p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                       class="group bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100 relative overflow-hidden">
                        <!-- Hover Effect Background -->
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <div class="relative z-10">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <i class="fas fa-{{ $category->icon }} text-white text-2xl"></i>
                            </div>
                            <h3 class="font-bold text-lg mb-2 text-gray-800 group-hover:text-blue-600 transition-colors duration-300">
                                {{ $category->name }}
                            </h3>
                            <p class="text-sm text-gray-600 bg-blue-50 rounded-full px-3 py-1 inline-block group-hover:bg-blue-100 transition-colors duration-300">
                                {{ $category->products_count }} products
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Products</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Handpicked selection of our most popular and trending items
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredProducts as $product)
                    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                        <!-- Product Image -->
                        <div class="relative overflow-hidden">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ $product->primaryImage->image_path ?? '/images/placeholder.jpg' }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            </a>
                            <!-- Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    Featured
                                </span>
                            </div>
                            <!-- Quick Actions -->
                            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <button class="bg-white p-2 rounded-full shadow-lg hover:bg-gray-50 transition-colors duration-200">
                                    <i class="far fa-heart text-gray-600"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="p-6">
                            <h3 class="font-semibold text-lg mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-blue-600">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            
                            <!-- Rating -->
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400 text-sm">
                                    @php
                                        $averageRating = $product->average_rating ?? 0;
                                        $fullStars = floor($averageRating);
                                        $hasHalfStar = $averageRating - $fullStars >= 0.5;
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $fullStars)
                                            <i class="fas fa-star"></i>
                                        @elseif($i == $fullStars + 1 && $hasHalfStar)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-gray-500 text-sm ml-2">({{ $product->review_count ?? 0 }})</span>
                            </div>

                            <!-- Price -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                    @if($product->compare_price && $product->compare_price > $product->price)
                                        <span class="text-lg text-gray-500 line-through">${{ number_format($product->compare_price, 2) }}</span>
                                    @endif
                                </div>
                                {{-- @if($product->compare_price && $product->compare_price > $product->price)
                                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-sm font-semibold">
                                        Save ${{ number_format($product->compare_price - $product->price, 2) }}
                                    </span>
                                @endif --}}
                            </div>

                            <!-- Add to Cart Button -->
                            <button type="button" 
                                    data-product-id="{{ $product->id }}"
                                    class="w-full add-to-cart-btn bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 px-6 rounded-xl font-semibold hover:from-blue-600 hover:to-purple-700 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-cart"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}" 
                   class="inline-flex items-center gap-2 bg-gray-800 text-white px-8 py-4 rounded-xl font-semibold hover:bg-gray-900 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    View All Products
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Best Selling Products -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Best Sellers</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Our most loved products by thousands of happy customers
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($bestSellingProducts as $product)
                    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                        <!-- Product Image -->
                        <div class="relative overflow-hidden">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ $product->primaryImage->image_path ?? '/images/placeholder.jpg' }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500">
                            </a>
                            <!-- Best Seller Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-crown mr-1"></i> Best Seller
                                </span>
                            </div>
                        </div>

                        <!-- Product Info -->
                        <div class="p-6">
                            <h3 class="font-semibold text-lg mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <!-- Price -->
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                    @if($product->compare_price && $product->compare_price > $product->price)
                                        <span class="text-lg text-gray-500 line-through">${{ number_format($product->compare_price, 2) }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Quick Add Button -->
                            <button type="button" 
                                    data-product-id="{{ $product->id }}"
                                    class="quick-add-btn w-full relative overflow-hidden bg-gradient-to-r from-orange-500 via-red-500 to-pink-500 hover:from-orange-600 hover:via-red-600 hover:to-pink-600 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-700 transform hover:scale-105 shadow-2xl hover:shadow-3xl group/btn">
                                
                                <!-- Animated Background Layers -->
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent -skew-x-12 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1500 ease-out"></div>
                                <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/20 via-transparent to-yellow-400/20 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-1000"></div>
                                
                                <!-- Sparkle Effects -->
                                <div class="absolute top-2 left-4 opacity-0 group-hover/btn:opacity-100 group-hover/btn:animate-sparkle-1">
                                    <i class="fas fa-sparkle text-yellow-300 text-xs"></i>
                                </div>
                                <div class="absolute bottom-2 right-4 opacity-0 group-hover/btn:opacity-100 group-hover/btn:animate-sparkle-2">
                                    <i class="fas fa-sparkle text-yellow-300 text-xs"></i>
                                </div>
                                
                                <!-- Button Content -->
                                <div class="relative z-10 flex items-center justify-center gap-3">
                                    <!-- Lightning Icon with Advanced Animation -->
                                    <div class="relative transform group-hover/btn:scale-110 group-hover/btn:rotate-12 transition-all duration-500">
                                        <i class="fas fa-bolt text-lg"></i>
                                        <div class="absolute -inset-1 bg-yellow-400/30 rounded-full blur-sm group-hover/btn:blur-md group-hover/btn:scale-150 opacity-0 group-hover/btn:opacity-100 transition-all duration-500"></div>
                                    </div>
                                    
                                    <!-- Text with Glow Effect -->
                                    <span class="font-semibold text-sm tracking-wide relative">
                                        <span class="relative z-10">QUICK ADD</span>
                                        <span class="absolute inset-0 text-white blur-sm group-hover/btn:blur-0 group-hover/btn:opacity-70 opacity-0 transition-all duration-500">QUICK ADD</span>
                                    </span>
                                    
                                    <!-- Flying Cart Icon -->
                                    <div class="absolute right-4 transform translate-x-8 opacity-0 group-hover/btn:translate-x-0 group-hover/btn:opacity-100 transition-all duration-500 delay-200">
                                        <i class="fas fa-shopping-cart text-sm"></i>
                                    </div>
                                </div>

                                <!-- Ripple Effect Container -->
                                <div class="ripple-container absolute inset-0 overflow-hidden rounded-2xl"></div>
                                
                                <!-- Success Animation Overlay -->
                                <div class="success-overlay absolute inset-0 bg-green-500 rounded-2xl flex items-center justify-center opacity-0 scale-0 transition-all duration-500">
                                    <div class="flex items-center gap-2 text-white font-semibold">
                                        <i class="fas fa-check-circle text-xl"></i>
                                        <span>Added!</span>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-purple-700 text-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold mb-4">Stay Updated</h2>
            <p class="text-xl mb-8 opacity-90">
                Get the latest deals, new arrivals, and exclusive offers delivered to your inbox
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center max-w-md mx-auto">
                <input type="email" placeholder="Enter your email" 
                       class="flex-1 px-6 py-4 rounded-xl text-gray-800 focus:outline-none focus:ring-2 focus:ring-yellow-300">
                <button class="bg-yellow-400 text-gray-800 px-8 py-4 rounded-xl font-semibold hover:bg-yellow-300 transition-all duration-300 transform hover:scale-105">
                    Subscribe
                </button>
            </div>
        </div>
    </section>

    <!-- Cart Notification Toast -->
    <div id="cart-toast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
        <div class="flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span id="toast-message">Product added to cart!</span>
        </div>
    </div>
@endsection

@push('styles')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Beautiful Quick Add Button Styles */
.quick-add-btn, .add-to-cart-btn {
    position: relative;
    border: none;
    outline: none;
    cursor: pointer;
    overflow: hidden;
    background-size: 200% 100%;
    background-position: 100% 0;
    transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
}

.quick-add-btn:hover, .add-to-cart-btn:hover {
    background-position: 0 0;
    border-color: rgba(255, 255, 255, 0.3);
    box-shadow: 0 20px 40px rgba(249, 115, 22, 0.4), 0 0 20px rgba(255, 255, 255, 0.3) inset;
}

/* Sparkle Animations */
@keyframes sparkle-1 {
    0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0; }
    50% { transform: translateY(-8px) rotate(180deg); opacity: 1; }
}

@keyframes sparkle-2 {
    0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0; }
    50% { transform: translateY(8px) rotate(-180deg); opacity: 1; }
}

.animate-sparkle-1 {
    animation: sparkle-1 2s ease-in-out infinite;
}

.animate-sparkle-2 {
    animation: sparkle-2 2s ease-in-out infinite 0.5s;
}

/* Enhanced Ripple Effect */
.quick-add-btn .ripple-container::after, .add-to-cart-btn .ripple-container::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 70%);
    transform: translate(-50%, -50%);
    opacity: 0;
}

.quick-add-btn:active .ripple-container::after, .add-to-cart-btn:active .ripple-container::after {
    animation: quick-add-ripple 0.6s ease-out;
}

@keyframes quick-add-ripple {
    0% {
        width: 0;
        height: 0;
        opacity: 1;
    }
    100% {
        width: 300px;
        height: 300px;
        opacity: 0;
    }
}

/* Pulse Glow Effect */
@keyframes quick-add-pulse {
    0%, 100% {
        box-shadow: 0 10px 30px rgba(249, 115, 22, 0.4),
                    0 0 0 0 rgba(255, 255, 255, 0.4);
    }
    50% {
        box-shadow: 0 15px 40px rgba(249, 115, 22, 0.6),
                    0 0 0 10px rgba(255, 255, 255, 0);
    }
}

.quick-add-btn:hover, .add-to-cart-btn:hover {
    animation: quick-add-pulse 2s infinite;
}

/* Success Animation */
.quick-add-btn.added .success-overlay, .add-to-cart-btn.added .success-overlay {
    opacity: 1;
    scale: 1;
}

.quick-add-btn.added > *:not(.success-overlay), .add-to-cart-btn.added > *:not(.success-overlay) {
    opacity: 0;
}

/* Lightning Bolt Animation */
@keyframes bolt-shake {
    0%, 100% { transform: scale(1) rotate(0deg); }
    25% { transform: scale(1.2) rotate(-5deg); }
    50% { transform: scale(1.3) rotate(5deg); }
    75% { transform: scale(1.2) rotate(-3deg); }
}

.quick-add-btn:hover .fa-bolt, .add-to-cart-btn:hover .fa-bolt {
    animation: bolt-shake 0.5s ease-in-out;
}

/* Text Glow Effect */
.quick-add-btn:hover span span:first-child, .add-to-cart-btn:hover span span:first-child {
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.8),
                 0 0 20px rgba(255, 255, 255, 0.6),
                 0 0 30px rgba(255, 255, 255, 0.4);
}

/* Gradient Border Effect */
.quick-add-btn::before, .add-to-cart-btn::before {
    content: '';
    position: absolute;
    inset: -2px;
    background: linear-gradient(45deg, #ff6b35, #f7931e, #ff0080, #ff6b35);
    border-radius: 24px;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.quick-add-btn:hover::before, .add-to-cart-btn:hover::before {
    opacity: 1;
    animation: border-rotate 3s linear infinite;
}

@keyframes border-rotate {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Bounce-in effect for cart icon */
@keyframes bounce-in {
    0% { transform: translateX(20px) scale(0.5); opacity: 0; }
    60% { transform: translateX(-5px) scale(1.1); }
    100% { transform: translateX(0) scale(1); opacity: 1; }
}

.quick-add-btn:hover .fa-shopping-cart, .add-to-cart-btn:hover .fa-shopping-cart {
    animation: bounce-in 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

/* Ensure buttons are clearly visible */
button {
    cursor: pointer;
}

/* Loading state for buttons */
button.loading {
    opacity: 0.7;
    cursor: not-allowed;
}

button.loading::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    top: 50%;
    left: 50%;
    margin-left: -10px;
    margin-top: -10px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    
    // Add to cart functionality for all buttons
    document.querySelectorAll('.add-to-cart-btn, .quick-add-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = this.getAttribute('data-product-id');
            if (!productId) {
                console.error('No product ID found');
                return;
            }
            
            addToCart(productId, this);
        });
    });

    // Enhanced ripple effect for quick add buttons
    document.querySelectorAll('.quick-add-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            createRippleEffect(this, e);
        });
    });

    function addToCart(productId, button) {
        // Show loading state
        button.classList.add('loading');
        button.disabled = true;

        // Make AJAX request
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                quantity: 1,
                _token: csrfToken
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success animation
                showSuccessAnimation(button);
                
                // Show toast notification
                showToast(data.message);
                
                // Update cart count in header (if you have one)
                updateCartCount(data.cart_count);
            } else {
                throw new Error(data.message || 'Failed to add product to cart');
            }
        })
        .catch(error => {
            console.error('Error adding to cart:', error);
            showToast('Error adding product to cart. Please try again.', 'error');
        })
        .finally(() => {
            // Remove loading state
            button.classList.remove('loading');
            button.disabled = false;
        });
    }

    function showSuccessAnimation(button) {
        button.classList.add('added');
        
        // Reset animation after delay
        setTimeout(() => {
            button.classList.remove('added');
        }, 2000);
    }

    function showToast(message, type = 'success') {
        const toast = document.getElementById('cart-toast');
        const toastMessage = document.getElementById('toast-message');
        
        if (!toast || !toastMessage) return;
        
        // Set message and style based on type
        toastMessage.textContent = message;
        
        if (type === 'error') {
            toast.style.backgroundColor = '#ef4444'; // red-500
        } else {
            toast.style.backgroundColor = '#10b981'; // green-500
        }
        
        // Show toast
        toast.classList.remove('translate-x-full');
        
        // Hide toast after 3 seconds
        setTimeout(() => {
            toast.classList.add('translate-x-full');
        }, 3000);
    }

    function updateCartCount(count) {
        // Update cart count in your header/navigation
        const cartCountElements = document.querySelectorAll('.cart-count, .cart-count-badge');
        cartCountElements.forEach(element => {
            element.textContent = count;
            element.style.display = count > 0 ? 'flex' : 'none';
        });
    }

    function createRippleEffect(button, event) {
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 1.5;
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 70%);
            transform: scale(0);
            animation: enhanced-ripple 0.8s ease-out;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
            z-index: 1;
        `;
        
        const rippleContainer = button.querySelector('.ripple-container');
        if (rippleContainer) {
            rippleContainer.appendChild(ripple);
            
            // Remove ripple after animation
            setTimeout(() => {
                ripple.remove();
            }, 800);
        }
    }

    // Add floating particles on hover for quick add buttons
    document.querySelectorAll('.quick-add-btn').forEach(button => {
        button.addEventListener('mouseenter', function() {
            createParticles(this);
        });
    });

    function createParticles(button) {
        const particles = ['✨', '⭐', '⚡', '🔥', '💫'];
        const rect = button.getBoundingClientRect();
        
        for (let i = 0; i < 8; i++) {
            const particle = document.createElement('span');
            particle.textContent = particles[Math.floor(Math.random() * particles.length)];
            particle.style.cssText = `
                position: absolute;
                pointer-events: none;
                font-size: 12px;
                opacity: 0;
                z-index: 2;
            `;
            
            const startX = Math.random() * rect.width;
            const startY = rect.height;
            
            particle.style.left = startX + 'px';
            particle.style.top = startY + 'px';
            
            button.appendChild(particle);
            
            // Animate particle
            const animation = particle.animate([
                { 
                    transform: 'translateY(0) scale(1) rotate(0deg)',
                    opacity: 1
                },
                { 
                    transform: `translateY(-${Math.random() * 60 + 20}px) translateX(${Math.random() * 40 - 20}px) scale(0) rotate(${Math.random() * 360}deg)`,
                    opacity: 0
                }
            ], {
                duration: Math.random() * 1000 + 1000,
                easing: 'cubic-bezier(0.4, 0, 0.2, 1)'
            });
            
            animation.onfinish = () => particle.remove();
        }
    }
});

// Add enhanced ripple animation
const enhancedStyle = document.createElement('style');
enhancedStyle.textContent = `
    @keyframes enhanced-ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(enhancedStyle);
</script>
@endpush