<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to proceed with checkout.');
        }

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Verify all products still exist and are available
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || !$product->is_visible) {
                return redirect()->route('cart.index')->with('error', 'Some products in your cart are no longer available.');
            }
        }

        $subtotal = 0;
        $items = [];
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            $itemSubtotal = $item['price'] * $item['quantity'];
            $subtotal += $itemSubtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $itemSubtotal,
                'image' => $item['image']
            ];
        }

        // Calculate tax and shipping (you can modify these as needed)
        $taxRate = 0.08; // 8% tax
        $tax = $subtotal * $taxRate;
        $shipping = $subtotal > 50 ? 0 : 9.99; // Free shipping over $50
        $discount = 0; // You can implement discount logic here
        $total = $subtotal + $tax + $shipping - $discount;

        return view('checkout.index', compact('items', 'subtotal', 'tax', 'shipping', 'discount', 'total'));
    }

    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to complete your order.'
            ], 401);
        }

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'payment_method' => 'required|in:credit_card,paypal,cash_on_delivery',
        ]);

        // Verify all products still exist and calculate subtotal
        $subtotal = 0;
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || !$product->is_visible) {
                return redirect()->route('cart.index')->with('error', 'Some products in your cart are no longer available.');
            }
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Calculate tax and shipping
        $taxRate = 0.08;
        $tax = $subtotal * $taxRate;
        $shipping = $subtotal > 50 ? 0 : 9.99;
        $discount = 0;
        $total = $subtotal + $tax + $shipping - $discount;

        // Generate unique order number
        $orderNumber = 'ORD-' . time() . '-' . rand(1000, 9999);

        // Prepare shipping address
        $shippingAddress = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'country' => $request->country,
        ];

        // Prepare billing address (same as shipping if not provided separately)
        $billingAddress = $request->billing_address_same 
            ? $shippingAddress
            : [
                'first_name' => $request->billing_first_name ?? $request->first_name,
                'last_name' => $request->billing_last_name ?? $request->last_name,
                'email' => $request->billing_email ?? $request->email,
                'phone' => $request->billing_phone ?? $request->phone,
                'address' => $request->billing_address ?? $request->address,
                'city' => $request->billing_city ?? $request->city,
                'state' => $request->billing_state ?? $request->state,
                'zip_code' => $request->billing_zip_code ?? $request->zip_code,
                'country' => $request->billing_country ?? $request->country,
            ];

        // Create order
        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => Auth::id(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'discount' => $discount,
            'total' => $total,
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_PENDING,
            'payment_method' => $request->payment_method,
            'shipping_address' => $shippingAddress,
            'billing_address' => $billingAddress,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
        ]);

        // Create order items
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'product_name' => $product->name,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);

            // Update product stock if you have stock management
            // $product->decrement('stock', $item['quantity']);
        }

        // Clear cart
        Session::forget('cart');

        // If it's an AJAX request, return JSON response
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Order placed successfully!'
            ]);
        }

        return redirect()->route('order.confirmation', $order->id)
            ->with('success', 'Order placed successfully!');
    }

    public function confirmation($orderId)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view your order.');
        }

        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->with(['orderItems.product.images'])
            ->firstOrFail();

        return view('checkout.confirmation', compact('order'));
    }
}