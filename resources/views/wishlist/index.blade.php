<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - ShopEasy</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('products.index') }}" class="text-xl font-bold text-gray-800 hover:text-blue-600 transition duration-200">
                        ShopEasy
                    </a>
                </div>
                <div class="flex items-center space-x-4 text-sm">
                    <a href="{{ route('products.index') }}" class="hover:text-blue-600">Continue Shopping</a>
                    @auth
                        <span class="text-gray-700">Welcome, {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-blue-600">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-600">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">My Wishlist</h1>
            
            @if(isset($wishlistItems) && $wishlistItems->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($wishlistItems as $item)
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col h-full">
                        <!-- Product Image -->
                        <div class="h-48 rounded-t-lg flex items-center justify-center overflow-hidden bg-gray-100">
                            @if($item->product && $item->product->images->count())
                                <img src="{{ $item->product->images->first()->image_path }}" 
                                     alt="{{ $item->product->name }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            @else
                                <span class="text-gray-500 text-sm">Product Image</span>
                            @endif
                        </div>
                        
                        <!-- Content Area -->
                        <div class="p-4 flex-1 flex flex-col">
                            <!-- Product Info -->
                            <h3 class="font-semibold text-gray-800 mb-2">{{ $item->product->name ?? 'Product' }}</h3>
                            <p class="text-gray-600 text-sm mb-4 flex-1">
                                {{ Str::limit($item->product->description ?? 'No description available', 80) }}
                            </p>
                            
                            <!-- Price -->
                            <div class="mt-auto">
                                <span class="text-lg font-bold text-blue-600">${{ number_format($item->product->price ?? 0, 2) }}</span>
                                @if($item->product->compare_price)
                                    <span class="text-sm text-gray-500 line-through ml-2">${{ number_format($item->product->compare_price, 2) }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Buttons -->
                        <div class="p-4 pt-0">
                            <!-- Add to Cart Button -->
                            <button class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                                🛒 Add to Cart
                            </button>
                            
                            <!-- Remove from Wishlist -->
                            <form method="POST" action="{{ route('wishlist.remove', $item->product->id ?? $item->id) }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full text-center text-red-600 hover:text-red-800 text-sm font-medium">
                                    ❌ Remove from Wishlist
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                    <div class="text-gray-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Your Wishlist is Empty</h3>
                    <p class="text-gray-500 mb-6">Save items you love for later.</p>
                    <a href="{{ route('products.index') }}" 
                       class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </main>
</body>
</html>