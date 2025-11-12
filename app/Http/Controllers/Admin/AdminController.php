<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class AdminController extends Controller
{
    public function dashboard()
    {
        try {
            $stats = [
                'total_orders' => Order::count(),
                'total_products' => Product::count(),
                'total_customers' => User::where('role', 'customer')->count(),
                'total_categories' => Category::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'completed_orders' => Order::where('status', 'completed')->count(),
                'revenue' => Order::where('status', 'completed')->sum('total_amount') ?? 0,
            ];

            $recentOrders = Order::with('user')
                ->latest()
                ->limit(10)
                ->get();

            return view('admin.dashboard', compact('stats', 'recentOrders'));
        } catch (\Exception $e) {
            // Fallback if there are database issues
            $stats = [
                'total_orders' => 0,
                'total_products' => 0,
                'total_customers' => 0,
                'total_categories' => 0,
                'pending_orders' => 0,
                'completed_orders' => 0,
                'revenue' => 0,
            ];

            $recentOrders = collect();

            return view('admin.dashboard', compact('stats', 'recentOrders'))
                ->with('error', 'Some data may not be available due to database setup.');
        }
    }
}