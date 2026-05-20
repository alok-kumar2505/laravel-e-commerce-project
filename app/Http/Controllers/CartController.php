<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Storefront;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        return view('cart.index', [
            'cartItems' => $cart,
            'cartCount' => Storefront::cartCount($cart),
            'subtotal' => Storefront::cartSubtotal($cart),
            'products' => [], // Removed demo cross-sell products
        ]);
    }

    public function add(Request $request, int $productId): RedirectResponse
    {
        $product = Product::with('category')->find($productId);

        abort_if(! $product, 404);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += 1;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'tag' => $product->category->name ?? 'New',
                'quantity' => 1,
            ];
        }

        $request->session()->put('cart', $cart);

        return back()->with('status', $product->name . ' added to your cart.');
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $validated['quantity'];
            $request->session()->put('cart', $cart);
        }

        return back()->with('status', 'Cart updated.');
    }

    public function remove(Request $request, int $productId): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$productId]);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Item removed from cart.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('status', 'Cart cleared.');
    }
}