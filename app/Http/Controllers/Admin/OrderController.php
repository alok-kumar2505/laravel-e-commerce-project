<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of all orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])
            ->latest();

        // Filter by order_status if provided
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        // Filter by payment_method if provided
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $orders = $query->paginate(20)->withQueryString();

        // Dashboard stats
        $stats = [
            'total'      => Order::count(),
            'pending'    => Order::where('order_status', 'pending')->count(),
            'accepted'   => Order::where('order_status', 'accepted')->count(),
            'delivered'  => Order::where('order_status', 'delivered')->count(),
            'revenue'    => Order::where('payment_status', 'completed')->sum('total_amount'),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Show detail for a single order.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the order_status of a given order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => ['required', 'in:' . implode(',', array_keys(Order::$orderStatuses))],
        ]);

        $order->update(['order_status' => $request->order_status]);

        return back()->with('success', 'Order #' . str_pad($order->id, 6, '0', STR_PAD_LEFT) . ' status updated to "' . Order::$orderStatuses[$request->order_status] . '".');
    }
}
