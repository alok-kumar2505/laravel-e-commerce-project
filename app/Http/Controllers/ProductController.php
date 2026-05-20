<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Support\Storefront;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Show a single product detail page.
     */
    public function show(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);

        $product->load(['category', 'reviews.user']);

        $avgRating  = $product->reviews->avg('rating');
        $ratingDist = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $product->reviews->where('rating', $i)->count();
            $ratingDist[$i] = [
                'count'   => $count,
                'percent' => $product->reviews->count()
                    ? round($count / $product->reviews->count() * 100)
                    : 0,
            ];
        }

        // Has the current user already reviewed this product?
        $userReview = $request->user()
            ? $product->reviews->firstWhere('user_id', $request->user()->id)
            : null;

        // Related products (same category, excluding this one)
        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('product.show', [
            'product'     => $product,
            'avgRating'   => $avgRating,
            'ratingDist'  => $ratingDist,
            'userReview'  => $userReview,
            'related'     => $related,
            'cartCount'   => Storefront::cartCount($cart),
            'status'      => session('status'),
            'userName'    => optional($request->user())->name,
        ]);
    }

    /**
     * Store a new review for a product.
     */
    public function storeReview(Request $request, Product $product)
    {
        if (! $request->user()) {
            return redirect()->route('login')->with('status', 'Please log in to leave a review.');
        }

        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title'  => ['nullable', 'string', 'max:120'],
            'body'   => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        ProductReview::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $request->user()->id],
            [
                'rating' => $request->rating,
                'title'  => $request->title,
                'body'   => $request->body,
            ]
        );

        return back()->with('status', 'Your review has been submitted. Thank you!');
    }
}
