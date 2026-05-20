<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Storefront;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $search = trim((string) $request->query('search', ''));
        
        $productsQuery = Product::with('category')->latest();
        if ($search) {
            $productsQuery->where('name', 'like', "%{$search}%")
                          ->orWhere('description', 'like', "%{$search}%");
        }
        $products = $productsQuery->take(8)->get();

        return view('home', [
            'categories' => Category::all(),
            'products' => $products,
            'search' => $search,
            'totalProducts' => Product::count(),
            'cartCount' => Storefront::cartCount($cart),
            'status' => session('status'),
            'userName' => optional($request->user())->name,
        ]);
    }

    public function collection(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $categorySlug = (string) $request->query('category', 'all');
        $search = trim((string) $request->query('search', ''));

        $productsQuery = Product::with('category')->latest();
        
        if ($categorySlug !== 'all') {
            $productsQuery->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($search) {
            $productsQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('collection.index', [
            'categories' => Category::all(),
            'category' => $categorySlug,
            'search' => $search,
            'products' => $productsQuery->get(),
            'cartCount' => Storefront::cartCount($cart),
            'status' => session('status'),
        ]);
    }

    public function about(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        return view('pages.about', [
            'cartCount' => Storefront::cartCount($cart),
            'status' => session('status'),
        ]);
    }

    public function contact(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        return view('pages.contact', [
            'cartCount' => Storefront::cartCount($cart),
            'status' => session('status'),
        ]);
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        return back()->with('status', 'Thanks for reaching out. We will reply soon.');
    }

    public function faq(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        return view('pages.faq', [
            'cartCount' => Storefront::cartCount($cart),
            'status' => session('status'),
        ]);
    }
}