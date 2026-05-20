@extends('layouts.storefront', ['title' => 'EchoMart | Cart'])

@section('content')
    <section class="cart-shell">
        <div class="panel">
            <span class="eyebrow">Shopping cart</span>
            <h1 style="font-size: clamp(2.2rem, 4vw, 4rem); margin-top: 16px;">Review items before checkout.</h1>
            <p class="lead">Your cart is stored in the session, so quantity changes and removals update instantly while you browse.</p>

            <div class="actions" style="margin-top: 18px;">
                <a class="ghost" href="/">Continue shopping</a>
                @if (! empty($cartItems))
                    <form method="POST" action="/cart/clear">
                        @csrf
                        @method('DELETE')
                        <button class="ghost" type="submit">Clear cart</button>
                    </form>
                @endif
            </div>

            <div class="table-list" style="margin-top: 22px;">
                @forelse ($cartItems as $item)
                    <article class="panel" style="margin-top:0; padding:18px;">
                        <div class="cart-item">
                            <div>
                                <span class="chip">{{ $item['tag'] }}</span>
                                <h3 style="margin-top: 10px;">{{ $item['name'] }}</h3>
                                <div class="cart-item__meta">
                                    <span>Unit price: ₹{{ number_format($item['price'], 2) }}</span>
                                    <span>Line total: ₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                </div>
                            </div>

                            <div class="quantity-form">
                                <form method="POST" action="/cart/{{ $item['id'] }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" min="1" max="99" name="quantity" value="{{ $item['quantity'] }}">
                                    <button class="ghost" type="submit">Update</button>
                                </form>

                                <form method="POST" action="/cart/{{ $item['id'] }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ghost" type="submit">Remove</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="notice">
                        <strong style="display:block; margin-bottom: 6px;">Your cart is empty.</strong>
                        <span class="muted">Add products from the home page to start building your order.</span>
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="panel summary-card">
            <span class="label">Order summary</span>
            <h2 style="margin-top: 16px;">Checkout-ready summary.</h2>

            <div class="summary-line">
                <span>Items in cart</span>
                <strong>{{ $cartCount }}</strong>
            </div>
            <div class="summary-line">
                <span>Shipping</span>
                <strong>Calculated later</strong>
            </div>
            <div class="summary-line">
                <span>Subtotal</span>
                <strong class="subtotal">₹{{ number_format($subtotal, 2) }}</strong>
            </div>

            <div style="margin-top: 22px;">
                <a class="cta" href="{{ route('checkout.show') }}" style="display:block; text-align:center; padding: 16px;">
                    Proceed to checkout →
                </a>
            </div>

            <div class="notice" style="margin-top: 18px;">
                <strong style="display:block; margin-bottom: 6px;">Secure checkout</strong>
                <span class="muted">Pay online via Razorpay (Cards, UPI, Netbanking) or choose Cash on Delivery.</span>
            </div>
        </aside>
    </section>
@endsection