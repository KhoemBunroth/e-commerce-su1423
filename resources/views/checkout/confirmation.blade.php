<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - ShopEasy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800 hover:text-blue-600 transition duration-200">
                    ShopEasy
                </a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow-sm p-8 text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-800 mb-4">Order Confirmed!</h1>
                <p class="text-gray-600 mb-2">Thank you for your purchase, {{ $order->customer_name }}!</p>
                <p class="text-gray-600 mb-6">Your order has been received and is being processed.</p>

                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Order Details</h3>
                            <p class="text-sm text-gray-600"><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p class="text-sm text-gray-600"><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y') }}</p>
                            <p class="text-sm text-gray-600"><strong>Total Amount:</strong> ${{ number_format($order->total, 2) }}</p>
                            <p class="text-sm text-gray-600"><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Shipping Address</h3>
                            <p class="text-sm text-gray-600">{{ $order->customer_name }}</p>
                            <p class="text-sm text-gray-600">{{ $order->shipping_address['address'] }}</p>
                            <p class="text-sm text-gray-600">
                                {{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['zip_code'] }}
                            </p>
                            <p class="text-sm text-gray-600">{{ $order->shipping_address['country'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Order Items</h3>
                    <div class="space-y-3">
                        @foreach($order->orderItems as $item)
                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center space-x-3">
                                @if($item->product->images->count())
                                    <img src="{{ $item->product->images->first()->image_path }}" 
                                         alt="{{ $item->product_name }}" 
                                         class="w-12 h-12 object-cover rounded">
                                @endif
                                <div class="text-left">
                                    <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                                    <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-800">${{ number_format($item->total, 2) }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('orders.show', $order->id) }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                        View Order Details
                    </a>
                    <a href="{{ route('products.index') }}" 
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition duration-200 font-semibold">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>