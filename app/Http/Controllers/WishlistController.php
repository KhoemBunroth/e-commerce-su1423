<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view your wishlist.');
        }

        $wishlistItems = Wishlist::where('user_id', Auth::id())
            ->with('product.images')
            ->get();

        return view('wishlist.index', compact('wishlistItems'));
    }

    public function add($productId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add items to wishlist.',
                'login_required' => true
            ]);
        }

        $product = Product::findOrFail($productId);

        // Check if already in wishlist
        $existingWishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();

        if ($existingWishlist) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in your wishlist.'
            ]);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $productId
        ]);

        $wishlistCount = Wishlist::where('user_id', Auth::id())->count();

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist successfully!',
            'wishlist_count' => $wishlistCount
        ]);
    }

    public function remove($productId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product removed from wishlist successfully!',
                'wishlist_count' => Wishlist::where('user_id', Auth::id())->count()
            ]);
        }

        return redirect()->route('wishlist.index')->with('success', 'Product removed from wishlist successfully!');
    }

    public function getWishlistCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $count = Wishlist::where('user_id', Auth::id())->count();
        return response()->json(['count' => $count]);
    }
}