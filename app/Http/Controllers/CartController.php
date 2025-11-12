<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        $totalItems = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $totalItems += $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total', 'totalItems'));
    }

    public function add($productId, Request $request)
    {
        try {
            $product = Product::findOrFail($productId);
            
            $cart = Session::get('cart', []);
            
            // Check if product already in cart
            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] += $request->quantity ?? 1;
            } else {
                $cart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => $product->price,
                    'image' => $product->images->first()->image_path ?? '/images/placeholder.jpg',
                    'quantity' => $request->quantity ?? 1,
                    'max_quantity' => 10 // You can set this based on stock
                ];
            }

            Session::put('cart', $cart);
            
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            // Always return JSON for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'cart_count' => $cartCount,
                    'message' => 'Product added to cart successfully!',
                    'cart_total' => $total ?? 0
                ]);
            }

            return redirect()->back()->with('success', 'Product added to cart successfully!');

        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error adding product to cart: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error adding product to cart.');
        }
    }

    public function update($itemId, Request $request)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$itemId]) && $request->quantity > 0) {
            $cart[$itemId]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        if ($request->ajax()) {
            $total = 0;
            $totalItems = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
                $totalItems += $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'cart_count' => $totalItems,
                'cart_total' => $total,
                'message' => 'Cart updated successfully!'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function remove($itemId, Request $request)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$itemId])) {
            unset($cart[$itemId]);
            Session::put('cart', $cart);
        }

        if ($request->ajax()) {
            $total = 0;
            $totalItems = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
                $totalItems += $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'cart_count' => $totalItems,
                'cart_total' => $total,
                'message' => 'Product removed from cart successfully!'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product removed from cart successfully!');
    }

    public function getCartCount()
    {
        $cart = Session::get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        
        return response()->json(['count' => $count]);
    }

    public function clear(Request $request)
    {
        Session::forget('cart');
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => 0,
                'cart_total' => 0,
                'message' => 'Cart cleared successfully!'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully!');
    }
}