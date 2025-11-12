@extends('layouts.app')

@section('title', 'Order Details - ShopEasy')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Orders
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-sm">
            <!-- Order Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Order {{ $order->formatted_order_number }}</h1>
                        <p class="text-gray-600">Placed on {{ $order->created_at->format('F j, Y \\a\\t g:i A') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                            {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'shipped' ? 'bg-blue-100 text-blue-800' : 
                               ($order->status === 'processing' ? 'bg-purple-100 text-purple-800' :
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                               'bg-yellow-100 text-yellow-800'))) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <p class="text-sm text-gray-600 mt-1">Payment: 
                            <span class="{{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center space-x-4 py-4 border-b border-gray-100">
                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center flex-shrink-0">
                            @if($item->product && $item->product->images && $item->product->images->count() > 0)
                                <img src="{{ $item->product->images->first()->image_path }}" 
                                     alt="{{ $item->product_name }}" 
                                     class="w-full h-full object-cover rounded">
                            @else
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $item->product_name }}</h3>
                            <p class="text-gray-600">Quantity: {{ $item->quantity }}</p>
                            <p class="text-green-600 font-semibold">
                                @if(method_exists($item, 'getFormattedPriceAttribute'))
                                    {{ $item->formatted_price }} each
                                @else
                                    ${{ number_format($item->price, 2) }} each
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-semibold text-gray-800">
                                @if(method_exists($item, 'getFormattedTotalAttribute'))
                                    {{ $item->formatted_total }}
                                @else
                                    ${{ number_format($item->total, 2) }}
                                @endif
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="max-w-md ml-auto space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">
                            @if(method_exists($order, 'getFormattedSubtotalAttribute'))
                                {{ $order->formatted_subtotal }}
                            @else
                                ${{ number_format($order->subtotal, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    @if($order->discount > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-semibold text-green-600">
                            @if(method_exists($order, 'getFormattedDiscountAttribute'))
                                -{{ $order->formatted_discount }}
                            @else
                                -${{ number_format($order->discount, 2) }}
                            @endif
                        </span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold">
                            @if(method_exists($order, 'getFormattedShippingAttribute'))
                                {{ $order->formatted_shipping }}
                            @else
                                ${{ number_format($order->shipping, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold">
                            @if(method_exists($order, 'getFormattedTaxAttribute'))
                                {{ $order->formatted_tax }}
                            @else
                                ${{ number_format($order->tax, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2">
                        <span>Total</span>
                        <span>
                            @if(method_exists($order, 'getFormattedTotalAttribute'))
                                {{ $order->formatted_total }}
                            @else
                                ${{ number_format($order->total, 2) }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="p-6 border-t border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Shipping Address</h3>
                        <div class="text-gray-600">
                            @if(is_array($order->shipping_address))
                                <p class="font-semibold">
                                    @if(method_exists($order, 'getCustomerNameAttribute'))
                                        {{ $order->customer_name }}
                                    @else
                                        {{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}
                                    @endif
                                </p>
                                <p>{{ $order->shipping_address['address'] ?? '' }}</p>
                                <p>{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip_code'] ?? '' }}</p>
                                <p>{{ $order->shipping_address['country'] ?? '' }}</p>
                                <p class="mt-2">Email: {{ $order->customer_email }}</p>
                                @if($order->customer_phone)
                                <p>Phone: {{ $order->customer_phone }}</p>
                                @endif
                            @else
                                <p>{{ $order->shipping_address }}</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">Payment Method</h3>
                        <div class="text-gray-600">
                            <p>{{ ucfirst($order->payment_method) ?? 'Not specified' }}</p>
                        </div>
                        
                        @if($order->notes)
                        <h3 class="text-lg font-semibold text-gray-800 mt-4 mb-3">Order Notes</h3>
                        <div class="text-gray-600">
                            <p>{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection