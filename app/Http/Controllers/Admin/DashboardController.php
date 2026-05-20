<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('order_status', 'pending')->count(),
            'revenue'         => Order::where('payment_status', 'completed')->sum('total_amount'),
            'total_products'  => Product::count(),
            'total_customers' => User::where('is_admin', false)->count(),
            'cod_orders'      => Order::where('payment_method', 'cod')->count(),
        ];

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}

