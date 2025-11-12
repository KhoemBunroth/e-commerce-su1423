    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            @if($currentCategory)
                {{ $currentCategory->name }} Products - ShopEasy
            @else
                All Products - ShopEasy
            @endif
        </title>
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
                                @if(request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                @if(request('brand'))
                                    <input type="hidden" name="brand" value="{{ request('brand') }}">
                                @endif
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
                        <a href="{{ route('products.index') }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ !request('category') ? 'bg-blue-800 font-medium' : '' }}">
                            All Products
                        </a>
                        <a href="{{ route('products.index', ['category' => 'electronics']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'electronics' ? 'bg-blue-800 font-medium' : '' }}">
                            Electronics
                        </a>
                        <a href="{{ route('products.index', ['category' => 'fashion']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'fashion' ? 'bg-blue-800 font-medium' : '' }}">
                            Fashion
                        </a>
                        <a href="{{ route('products.index', ['category' => 'home-kitchen']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'home-kitchen' ? 'bg-blue-800 font-medium' : '' }}">
                            Home & Kitchen
                        </a>
                        <a href="{{ route('products.index', ['category' => 'beauty']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'beauty' ? 'bg-blue-800 font-medium' : '' }}">
                            Beauty
                        </a>
                        <a href="{{ route('products.index', ['category' => 'sports']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'sports' ? 'bg-blue-800 font-medium' : '' }}">
                            Sports
                        </a>
                        <a href="{{ route('products.index', ['category' => 'books']) }}" 
                        class="whitespace-nowrap hover:bg-blue-700 px-3 py-2 rounded transition duration-200 {{ request('category') == 'books' ? 'bg-blue-800 font-medium' : '' }}">
                            Books
                        </a>
                    </div>
                </div>
            </nav>
        </header>

        <main class="container mx-auto px-4 py-8">
            <!-- Active Filters & Clear Options -->
            @if(request('category') || request('brand') || request('search'))
            <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <span class="font-semibold text-gray-700">Active Filters:</span>
                        
                        @if(request('category'))
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center">
                            Category: {{ $currentCategory->name ?? request('category') }}
                            <a href="{{ route('products.index', request()->except('category')) }}" 
                            class="ml-2 text-blue-600 hover:text-blue-800 font-bold">
                                &times;
                            </a>
                        </span>
                        @endif
                        
                        @if(request('brand'))
                        @php
                            $currentBrand = $brands->firstWhere('slug', request('brand'));
                        @endphp
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm flex items-center">
                            Brand: {{ $currentBrand->name ?? request('brand') }}
                            <a href="{{ route('products.index', request()->except('brand')) }}" 
                            class="ml-2 text-green-600 hover:text-green-800 font-bold">
                                &times;
                            </a>
                        </span>
                        @endif
                        
                        @if(request('search'))
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm flex items-center">
                            Search: "{{ request('search') }}"
                            <a href="{{ route('products.index', request()->except('search')) }}" 
                            class="ml-2 text-purple-600 hover:text-purple-800 font-bold">
                                &times;
                            </a>
                        </span>
                        @endif
                    </div>
                    
                    <a href="{{ route('products.index') }}" 
                    class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200 text-sm font-medium">
                        Clear All Filters
                    </a>
                </div>
            </div>
            @endif

            <!-- Page Title & Sorting -->
            <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        @if($currentCategory)
                            {{ $currentCategory->name }} Products
                        @else
                            All Products
                        @endif
                    </h1>
                    <p class="text-gray-600 mt-2">
                        @if($currentCategory)
                            Discover amazing {{ strtolower($currentCategory->name) }} products at great prices
                        @else
                            Discover amazing products at great prices
                        @endif
                        @if(request('brand'))
                            from {{ $currentBrand->name ?? request('brand') }}
                        @endif
                        @if(request('search'))
                            matching "{{ request('search') }}"
                        @endif
                    </p>
                </div>
                
                <!-- Sorting -->
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Sort by:</span>
                    <select id="sort-select" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-8">
                <!-- Sidebar Filters -->
                <aside class="w-64 flex-shrink-0">
                    <!-- Categories Filter -->
                    @if($categories->count())
                    <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-lg text-gray-800">Categories</h3>
                            @if(request('category'))
                            <a href="{{ route('products.index', request()->except('category')) }}" 
                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Clear
                            </a>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('products.index', request()->except('category')) }}" 
                            class="block px-3 py-2 rounded hover:bg-gray-100 transition duration-200 {{ !request('category') ? 'bg-blue-50 text-blue-600 font-medium border border-blue-200' : 'text-gray-700' }}">
                                <i class="fas fa-folder mr-2"></i>All Categories
                            </a>
                            @foreach($categories as $category)
                            <a href="{{ route('products.index', array_merge(request()->except('category'), ['category' => $category->slug])) }}" 
                            class="block px-3 py-2 rounded hover:bg-gray-100 transition duration-200 {{ request('category') == $category->slug ? 'bg-blue-50 text-blue-600 font-medium border border-blue-200' : 'text-gray-700' }}">
                                <i class="fas fa-{{ $category->icon }} mr-2"></i>{{ $category->name }}
                                @if(request('category') == $category->slug)
                                <span class="float-right text-blue-600 font-bold">✓</span>
                                @endif
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Brands Filter -->
                    @if($brands->count())
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-lg text-gray-800">Brands</h3>
                            @if(request('brand'))
                            <a href="{{ route('products.index', request()->except('brand')) }}" 
                            class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                                Clear
                            </a>
                            @endif
                        </div>
                        <div class="space-y-1">
                            <a href="{{ route('products.index', request()->except('brand')) }}" 
                            class="block px-3 py-2 rounded hover:bg-gray-100 transition duration-200 {{ !request('brand') ? 'bg-blue-50 text-blue-600 font-medium border border-blue-200' : 'text-gray-700' }}">
                                <i class="fas fa-building mr-2"></i>All Brands
                            </a>
                            @foreach($brands as $brand)
                            <a href="{{ route('products.index', array_merge(request()->except('brand'), ['brand' => $brand->slug])) }}" 
                            class="block px-3py-2 rounded hover:bg-gray-100 transition duration-200 {{ request('brand') == $brand->slug ? 'bg-blue-50 text-blue-600 font-medium border border-blue-200' : 'text-gray-700' }}">
                                {{ $brand->name }}
                                @if(request('brand') == $brand->slug)
                                <span class="float-right text-blue-600 font-bold">✓</span>
                                @endif
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </aside>

                <!-- Products Grid -->
                <div class="flex-1">
                    @if($products->count())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col h-full group">
                                <!-- Product Image -->
                                <div class="h-48 rounded-t-lg flex items-center justify-center overflow-hidden bg-gray-100 relative">
                                    @if($product->images->count() && $product->images->first()->image_path)
                                        <img src="{{ $product->images->first()->image_path }}" 
                                            alt="{{ $product->images->first()->alt_text ?? $product->name }}" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <!-- Fallback images based on category -->
                                        @if($product->category_id == 1) <!-- Electronics -->
                                            <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @elseif($product->category_id == 2) <!-- Fashion -->
                                            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @elseif($product->category_id == 3) <!-- Home & Kitchen -->
                                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @elseif($product->category_id == 4) <!-- Beauty -->
                                            <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @elseif($product->category_id == 5) <!-- Sports -->
                                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @else <!-- Books -->
                                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover">
                                        @endif
                                    @endif
                                    
                                    <!-- Quick Actions -->
                                    <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col gap-2">
                                        <button class="add-to-wishlist-btn bg-white p-2 rounded-full shadow-lg hover:bg-red-50 transition-colors duration-200"
                                                data-product-id="{{ $product->id }}"
                                                title="Add to Wishlist">
                                            <i class="far fa-heart text-gray-600 hover:text-red-500"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Discount Badge -->
                                    @if($product->compare_price && $product->compare_price > $product->price)
                                    <div class="absolute top-2 left-2">
                                        <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                            Save {{ number_format((($product->compare_price - $product->price) / $product->compare_price) * 100, 0) }}%
                                        </span>
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Content Area -->
                                <div class="p-4 flex-1 flex flex-col">
                                    <!-- Product Info -->
                                    <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2 hover:text-blue-600 transition-colors duration-200">
                                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-3 flex-1">
                                        {{ Str::limit($product->description, 80) }}
                                    </p>
                                    
                                    <!-- Brand & Rating -->
                                    <div class="flex items-center justify-between mb-3">
                                        @if($product->brand)
                                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                            {{ $product->brand->name }}
                                        </span>
                                        @endif
                                        
                                        @if($product->reviews->count())
                                        <div class="flex items-center">
                                            <div class="flex text-yellow-400 text-xs">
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
                                            <span class="text-xs text-gray-500 ml-1">({{ $product->reviews->count() }})</span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Price -->
                                    <div class="mt-auto">
                                        <span class="text-lg font-bold text-blue-600">${{ number_format($product->price, 2) }}</span>
                                        @if($product->compare_price)
                                            <span class="text-sm text-gray-500 line-through ml-2">${{ number_format($product->compare_price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Buttons - Always at bottom -->
                                <div class="p-4 pt-0">
                                    <!-- Add to Cart Button -->
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-medium flex items-center justify-center gap-2">
                                            <i class="fas fa-shopping-cart"></i>
                                            Add to Cart
                                        </button>
                                    </form>
                                    
                                    <!-- View Details -->
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                    class="block w-full mt-2 text-center text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors duration-200">
                                        <i class="fas fa-eye mr-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $products->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                            <div class="text-gray-400 mb-4">
                                <i class="fas fa-search fa-3x"></i>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Products Found</h3>
                            <p class="text-gray-500 mb-6">We couldn't find any products matching your criteria.</p>
                            
                            @if(request('category') || request('brand') || request('search'))
                            <div class="flex flex-wrap gap-2 justify-center">
                                @if(request('category'))
                                <a href="{{ route('products.index', request()->except('category')) }}" 
                                class="inline-block bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200 text-sm">
                                    Clear Category
                                </a>
                                @endif
                                @if(request('brand'))
                                <a href="{{ route('products.index', request()->except('brand')) }}" 
                                class="inline-block bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200 text-sm">
                                    Clear Brand
                                </a>
                                @endif
                                @if(request('search'))
                                <a href="{{ route('products.index', request()->except('search')) }}" 
                                class="inline-block bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200 text-sm">
                                    Clear Search
                                </a>
                                @endif
                                <a href="{{ route('products.index') }}" 
                                class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                                    Show All Products
                                </a>
                            </div>
                            @else
                            <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                                Browse All Products
                            </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </main>

        <!-- Footer -->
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

                // Sort functionality
                $('#sort-select').change(function() {
                    const sort = $(this).val();
                    const url = new URL(window.location.href);
                    url.searchParams.set('sort', sort);
                    window.location.href = url.toString();
                });

                // Add to Cart functionality
                $('.add-to-cart-form').on('submit', function(e) {
                    e.preventDefault();
                    
                    const form = $(this);
                    const button = form.find('button');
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
                                heartIcon.removeClass('far fa-heart').addClass('fas fa-heart text-red-500');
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