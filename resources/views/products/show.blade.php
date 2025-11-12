<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - ShopEasy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            transform: translateX(400px);
            transition: transform 0.3s ease;
        }
        .notification.show {
            transform: translateX(0);
        }
        .notification.success {
            background-color: #10b981;
        }
        .notification.error {
            background-color: #ef4444;
        }
        .notification.warning {
            background-color: #f59e0b;
        }
        .thumbnail.active {
            border-color: #3b82f6;
            border-width: 2px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Notification Container -->
    <div id="notification-container"></div>

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800 hover:text-blue-600 transition duration-200">
                        ShopEasy
                    </a>
                    <div class="flex-1 max-w-2xl">
                        <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
                            <input type="text" 
                                   name="search" 
                                   placeholder="Search products..." 
                                   value="{{ request('search') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="flex items-center space-x-6 text-sm">
                    <a href="{{ route('orders.index') }}" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Orders</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200">
                        <i class="fas fa-heart"></i>
                        <span>Wishlist</span>
                        <span id="wishlist-count" class="bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                    </a>
                    {{-- <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200">
                        <i class="fas fa-cog"></i>
                        <span>Admin</span>
                    </a> --}}
                    @auth
                        <a href="#" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200">
                            <i class="fas fa-user"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200">
                            <i class="fas fa-user"></i>
                            <span>Login</span>
                        </a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="flex items-center gap-1 text-gray-700 hover:text-blue-600 transition duration-200 relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Cart</span>
                        <span id="cart-count" class="bg-blue-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center absolute -top-2 -right-2">0</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
        <nav class="bg-blue-600 text-white">
            <div class="container mx-auto px-4">
                <div class="flex space-x-8 py-3 overflow-x-auto">
                    <a href="{{ route('products.index') }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">All Products</a>
                    <a href="{{ route('products.index', ['category' => 'electronics']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Electronics</a>
                    <a href="{{ route('products.index', ['category' => 'fashion']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Fashion</a>
                    <a href="{{ route('products.index', ['category' => 'home-kitchen']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Home & Kitchen</a>
                    <a href="{{ route('products.index', ['category' => 'beauty']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Beauty</a>
                    <a href="{{ route('products.index', ['category' => 'sports']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Sports</a>
                    <a href="{{ route('products.index', ['category' => 'books']) }}" class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200">Books</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition duration-200">Home</a></li>
                <li class="flex items-center">
                    <span class="mx-2">/</span>
                    <a href="{{ route('products.index', ['category' => $product->category->slug ?? '']) }}" class="hover:text-blue-600 transition duration-200">
                        {{ $product->category->name ?? 'Products' }}
                    </a>
                </li>
                <li class="flex items-center">
                    <span class="mx-2">/</span>
                    <span class="text-gray-400">{{ $product->name }}</span>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Product Images -->
                <div>
                    <!-- Main Image -->
                    <div class="bg-gray-100 h-96 rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                        <img id="main-image" 
                             src="{{ $product->images->count() ? $product->images->first()->image_path : 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover">
                    </div>
                    
                    <!-- Thumbnails -->
                    <div class="grid grid-cols-4 gap-2">
                        @if($product->images->count())
                            @foreach($product->images as $index => $image)
                            <div class="thumbnail cursor-pointer border-2 border-transparent rounded hover:border-blue-500 transition duration-200 {{ $index === 0 ? 'active border-blue-500' : '' }}"
                                 data-image="{{ $image->image_path }}">
                                <img src="{{ $image->image_path }}" 
                                     alt="{{ $image->alt_text ?? $product->name }}" 
                                     class="w-full h-20 object-cover rounded">
                            </div>
                            @endforeach
                        @else
                            @for($i = 0; $i < 4; $i++)
                            <div class="bg-gray-200 h-20 rounded flex items-center justify-center">
                                <span class="text-gray-400 text-xs">No Image</span>
                            </div>
                            @endfor
                        @endif
                    </div>
                </div>

                <!-- Product Details -->
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                    
                    <!-- Brand & Category -->
                    <div class="flex items-center space-x-4 mb-4">
                        @if($product->brand)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-tag mr-1"></i>{{ $product->brand->name }}
                        </span>
                        @endif
                        @if($product->category)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-folder mr-1"></i>{{ $product->category->name }}
                        </span>
                        @endif
                    </div>

                    <!-- Rating -->
                    @if($product->reviews->count())
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400 text-sm">
                            @php
                                $avgRating = $product->reviews->avg('rating');
                                $fullStars = floor($avgRating);
                                $hasHalfStar = $avgRating - $fullStars >= 0.5;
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
                        <span class="text-gray-600 text-sm ml-2">({{ $product->reviews->count() }} reviews)</span>
                    </div>
                    @endif

                    <!-- Price -->
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-blue-600">${{ number_format($product->price, 2) }}</span>
                        @if($product->compare_price)
                        <span class="text-xl text-gray-500 line-through ml-2">${{ number_format($product->compare_price, 2) }}</span>
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm ml-2">
                            Save {{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}%
                        </span>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                    </div>

                    <!-- Add to Cart -->
                    <div class="mb-6">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                            @csrf
                            <div class="flex items-center space-x-4 mb-4">
                                <!-- Quantity Selector -->
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button type="button" class="quantity-minus px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-l-lg transition duration-200">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" value="1" min="1" max="10" 
                                           class="quantity-input w-16 text-center border-0 focus:ring-0 focus:outline-none">
                                    <button type="button" class="quantity-plus px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-r-lg transition duration-200">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <!-- Add to Cart Button -->
                                <button type="submit" 
                                        class="flex-1 bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold flex items-center justify-center gap-2">
                                    <i class="fas fa-shopping-cart"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </form>
                        
                        <!-- Add to Wishlist -->
                        <button type="button" 
                                class="w-full add-to-wishlist-btn border-2 {{ $product->is_in_wishlist ? 'border-red-500 bg-red-50 text-red-600' : 'border-gray-300 text-gray-700 hover:border-red-300 hover:bg-red-50 hover:text-red-600' }} py-3 px-6 rounded-lg transition duration-200 font-semibold flex items-center justify-center gap-2"
                                data-product-id="{{ $product->id }}"
                                data-in-wishlist="{{ $product->is_in_wishlist ? 'true' : 'false' }}">
                            <i class="{{ $product->is_in_wishlist ? 'fas' : 'far' }} fa-heart"></i>
                            {{ $product->is_in_wishlist ? 'In Wishlist' : 'Add to Wishlist' }}
                        </button>
                    </div>

                    <!-- Product Features -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="font-semibold text-gray-700 mb-3">Features</h3>
                        <ul class="grid grid-cols-1 gap-2 text-sm text-gray-600">
                            <li class="flex items-center">
                                <i class="fas fa-shipping-fast text-green-500 mr-2"></i>
                                Free shipping on orders over $50
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-undo-alt text-green-500 mr-2"></i>
                                30-day return policy
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-lock text-green-500 mr-2"></i>
                                Secure checkout
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-headset text-green-500 mr-2"></i>
                                24/7 customer support
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            @if($product->reviews && $product->reviews->count())
            <div class="mt-12 border-t border-gray-200 pt-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Customer Reviews</h2>
                <div class="space-y-6">
                    @foreach($product->reviews as $review)
                    <div class="border-b border-gray-200 pb-6 last:border-b-0">
                        <div class="flex items-center mb-2">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                                @endfor
                            </div>
                            <span class="ml-2 text-sm font-semibold text-gray-700">{{ $review->user->name ?? 'Anonymous' }}</span>
                            <span class="ml-4 text-xs text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <p class="text-gray-600 mb-2">{{ $review->comment }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Related Products -->
        @if($relatedProducts && $relatedProducts->count())
        <section class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 p-4">
                    <div class="bg-gray-200 h-40 rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                        @if($relatedProduct->images->count())
                            <img src="{{ $relatedProduct->images->first()->image_path }}" 
                                 alt="{{ $relatedProduct->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-gray-500">No Image</span>
                        @endif
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $relatedProduct->name }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-blue-600">${{ number_format($relatedProduct->price, 2) }}</span>
                        <a href="{{ route('products.show', $relatedProduct->slug) }}" 
                           class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition duration-200">
                            View
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="text-center">
                <p>&copy; 2025 ShopEasy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Initialize cart and wishlist counts
            updateCartCount();
            updateWishlistCount();

            // Image gallery functionality
            $('.thumbnail').on('click', function() {
                const imageUrl = $(this).data('image');
                $('#main-image').attr('src', imageUrl);
                $('.thumbnail').removeClass('active');
                $(this).addClass('active');
            });

            // Quantity selector functionality
            $('.quantity-minus').on('click', function() {
                const input = $(this).closest('.flex').find('.quantity-input');
                let value = parseInt(input.val());
                if (value > 1) {
                    input.val(value - 1);
                }
            });

            $('.quantity-plus').on('click', function() {
                const input = $(this).closest('.flex').find('.quantity-input');
                let value = parseInt(input.val());
                if (value < 10) {
                    input.val(value + 1);
                }
            });

            // Add to Cart functionality
            $('.add-to-cart-form').on('submit', function(e) {
                e.preventDefault();
                
                const form = $(this);
                const button = form.find('button[type="submit"]');
                const originalText = button.html();
                
                // Show loading state
                button.html('<i class="fas fa-spinner fa-spin"></i> Adding...');
                button.prop('disabled', true);
                
                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            updateCartCount(response.cart_count);
                            showNotification(response.message, 'success');
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error adding product to cart', 'error');
                    },
                    complete: function() {
                        button.html(originalText);
                        button.prop('disabled', false);
                    }
                });
            });

            // Add to Wishlist functionality - FIXED ROUTE
            $('.add-to-wishlist-btn').on('click', function() {
                const button = $(this);
                const productId = button.data('product-id');
                const isInWishlist = button.data('in-wishlist') === 'true';
                const heartIcon = button.find('i');
                
                // Use the correct route with productId parameter
                const url = '{{ route("wishlist.add", ["productId" => ":productId"]) }}'.replace(':productId', productId);
                
                $.ajax({
                    url: url,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            button.data('in-wishlist', 'true');
                            button.removeClass('border-gray-300 text-gray-700 hover:border-red-300 hover:bg-red-50 hover:text-red-600');
                            button.addClass('border-red-500 bg-red-50 text-red-600');
                            heartIcon.removeClass('far').addClass('fas');
                            button.html('<i class="fas fa-heart"></i> In Wishlist');
                            updateWishlistCount(response.wishlist_count);
                            showNotification(response.message, 'success');
                        } else {
                            if (response.login_required) {
                                showNotification(response.message, 'warning');
                                setTimeout(() => {
                                    window.location.href = '{{ route("login") }}';
                                }, 2000);
                            } else {
                                showNotification(response.message, 'error');
                            }
                        }
                    },
                    error: function(xhr) {
                        showNotification('Error adding product to wishlist', 'error');
                    }
                });
            });

            // Update cart count
            function updateCartCount() {
                $.get('{{ route("cart.count") }}', function(response) {
                    $('#cart-count').text(response.count);
                });
            }

            // Update wishlist count
            function updateWishlistCount() {
                $.get('{{ route("wishlist.count") }}', function(response) {
                    $('#wishlist-count').text(response.count);
                });
            }

            // Show notification
            function showNotification(message, type = 'info') {
                const notification = $(`
                    <div class="notification ${type}">
                        <i class="fas fa-${getNotificationIcon(type)} mr-2"></i>
                        ${message}
                    </div>
                `);
                
                $('#notification-container').append(notification);
                
                setTimeout(() => {
                    notification.addClass('show');
                }, 100);
                
                setTimeout(() => {
                    notification.removeClass('show');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 3000);
            }

            function getNotificationIcon(type) {
                const icons = {
                    'success': 'check-circle',
                    'error': 'exclamation-circle',
                    'warning': 'exclamation-triangle',
                    'info': 'info-circle'
                };
                return icons[type] || 'info-circle';
            }
        });
    </script>
</body>
</html>