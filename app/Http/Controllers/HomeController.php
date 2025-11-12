<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Get categories with product counts
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function($query) {
                $query->where('is_visible', true);
            }])
            ->orderBy('order')
            ->get();

        // Get featured products (visible products in random order)
        $featuredProducts = Product::where('is_visible', true)
            ->with(['images', 'category', 'brand'])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        // Get best selling products (you can modify this logic based on your order data)
        $bestSellingProducts = Product::where('is_visible', true)
            ->with(['images', 'category', 'brand'])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts', 'bestSellingProducts'));
    }
}