<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // If user is logged in, show their orders
        if (Auth::check()) {
            // Get orders for the logged in user - using orderItems relationship
            $orders = Order::where('user_id', Auth::id())
                         ->with('orderItems.product.images') // Load order items with product and images
                         ->latest()
                         ->get();
            
            return view('orders.index', compact('orders'));
        }
        
        // If not logged in, redirect to login
        return redirect()->route('login')->with('error', 'Please login to view your orders.');
    }

    public function show($id)
    {
        // Find order by ID and ensure it belongs to authenticated user
        $order = Order::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->with(['orderItems.product.images']) // Load order items with product and images
                    ->first();

        // If order not found or doesn't belong to user
        if (!$order) {
            abort(404, 'Order not found or you do not have permission to view it.');
        }
        
        return view('orders.show', compact('order'));
    }
}