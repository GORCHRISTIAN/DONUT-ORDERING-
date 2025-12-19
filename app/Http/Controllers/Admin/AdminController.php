<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donut;
use App\Models\Order;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        $totalDonuts = Donut::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $totalCategories = Category::count();
        
        $recentOrders = Order::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalDonuts', 'totalOrders', 'totalRevenue', 'totalCategories', 'recentOrders'));
    }
}