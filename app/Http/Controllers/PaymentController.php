<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Storefront;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    //  Show checkout page (address + payment method selector)
    // ─────────────────────────────────────────────────────────────────

    public function showCheckout(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        return view('checkout.show', [
            'cartItems'  => $cart,
            'cartCount'  => Storefront::cartCount($cart),
            'subtotal'   => Storefront::cartSubtotal($cart),
            'razorpayKey' => config('razorpay.key_id'),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    //  Razorpay: create an order server-side and return JSON
    // ─────────────────────────────────────────────────────────────────

    public function createRazorpayOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'shipping_name'    => ['required', 'string', 'max:120'],
            'shipping_phone'   => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        $cart     = $request->session()->get('cart', []);
        $subtotal = Storefront::cartSubtotal($cart);

        if (empty($cart) || $subtotal <= 0) {
            return response()->json(['error' => 'Cart is empty.'], 422);
        }

        $api = new Api(config('razorpay.key_id'), config('razorpay.key_secret'));

        $razorpayOrder = $api->order->create([
            'receipt'         => 'receipt_' . time(),
            'amount'          => $subtotal * 100, // paise
            'currency'        => 'INR',
            'payment_capture' => 1,
        ]);

        // Persist a pending Order so we can match on verify
        $order = Order::create([
            'user_id'          => $request->user()->id,
            'total_amount'     => $subtotal,
            'payment_method'   => 'razorpay',
            'payment_status'   => 'pending',
            'razorpay_order_id'=> $razorpayOrder->id,
            'shipping_name'    => $validated['shipping_name'],
            'shipping_phone'   => $validated['shipping_phone'],
            'shipping_address' => $validated['shipping_address'],
        ]);

        // Save order items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        // Store order ID in session so verify can retrieve it
        $request->session()->put('pending_order_id', $order->id);

        return response()->json([
            'razorpay_order_id' => $razorpayOrder->id,
            'amount'            => $subtotal * 100,
            'currency'          => 'INR',
            'key'               => config('razorpay.key_id'),
            'name'              => $validated['shipping_name'],
            'email'             => $request->user()->email ?? '',
            'contact'           => $validated['shipping_phone'],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    //  Razorpay: verify signature after payment
    // ─────────────────────────────────────────────────────────────────

    public function verifyPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'razorpay_order_id'   => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature'  => ['required', 'string'],
        ]);

        $api = new Api(config('razorpay.key_id'), config('razorpay.key_secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
                'razorpay_signature'  => $validated['razorpay_signature'],
            ]);
        } catch (SignatureVerificationError $e) {
            // Mark order as failed
            $orderId = $request->session()->pull('pending_order_id');
            if ($orderId) {
                Order::where('id', $orderId)->update(['payment_status' => 'failed']);
            }

            return redirect()->route('checkout.failed')
                ->with('error', 'Payment verification failed. Please try again.');
        }

        // Signature valid — update order
        $orderId = $request->session()->pull('pending_order_id');
        $order   = Order::findOrFail($orderId);

        $order->update([
            'payment_status'     => 'completed',
            'razorpay_payment_id'=> $validated['razorpay_payment_id'],
            'razorpay_signature' => $validated['razorpay_signature'],
        ]);

        // Clear cart only after successful payment
        $request->session()->forget('cart');

        return redirect()->route('checkout.success', ['order' => $order->id])
            ->with('order_id', $order->id);
    }

    // ─────────────────────────────────────────────────────────────────
    //  COD checkout — save order and clear cart
    // ─────────────────────────────────────────────────────────────────

    public function codCheckout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_name'    => ['required', 'string', 'max:120'],
            'shipping_phone'   => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:500'],
        ]);

        $cart     = $request->session()->get('cart', []);
        $subtotal = Storefront::cartSubtotal($cart);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        $order = Order::create([
            'user_id'          => $request->user()->id,
            'total_amount'     => $subtotal,
            'payment_method'   => 'cod',
            'payment_status'   => 'cod_pending',
            'shipping_name'    => $validated['shipping_name'],
            'shipping_phone'   => $validated['shipping_phone'],
            'shipping_address' => $validated['shipping_address'],
        ]);

        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);
        }

        $request->session()->forget('cart');

        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    // ─────────────────────────────────────────────────────────────────
    //  My Orders — list all orders for the logged-in user
    // ─────────────────────────────────────────────────────────────────

    public function myOrders(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->latest()
            ->get();

        return view('orders.index', [
            'orders'    => $orders,
            'cartCount' => Storefront::cartCount($request->session()->get('cart', [])),
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    //  Success / Failed pages
    // ─────────────────────────────────────────────────────────────────

    public function success(Request $request): View
    {
        $orderId = $request->query('order');
        $order   = $orderId ? Order::with('items')->find($orderId) : null;

        return view('checkout.success', [
            'order'     => $order,
            'cartCount' => 0,
        ]);
    }

    public function failed(Request $request): View
    {
        return view('checkout.failed', [
            'cartCount' => Storefront::cartCount($request->session()->get('cart', [])),
            'error'     => $request->session()->get('error', 'Something went wrong with your payment.'),
        ]);
    }
}
