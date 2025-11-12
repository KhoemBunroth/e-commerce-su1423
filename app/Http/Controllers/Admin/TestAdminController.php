<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestAdminController extends Controller
{
    public function test()
    {
        return 'Test Admin Controller Works!';
    }
    
    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'total_orders' => 0,
                'total_products' => 0,
                'total_customers' => 0,
                'total_categories' => 0,
                'pending_orders' => 0,
                'completed_orders' => 0,
                'revenue' => 0,
            ],
            'recentOrders' => []
        ]);
    }
}