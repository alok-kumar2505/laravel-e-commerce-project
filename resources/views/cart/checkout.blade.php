@extends('layouts.storefront', ['title' => 'EchoMart | Checkout Complete'])

@section('content')
    <section class="panel" style="text-align:center; padding: 42px 28px;">
        <span class="eyebrow">Order placed</span>
        <h1 style="font-size: clamp(2.2rem, 4vw, 4rem); margin-top: 16px;">Checkout placeholder completed.</h1>
        <p class="lead" style="max-width: 720px; margin: 0 auto;">This version is ready for future payment integration. For now, it shows a completed state and clears the cart after confirming the subtotal.</p>

        <div class="stats" style="margin-top: 28px;">
            <div class="stat">
                <strong>{{ $cartCount }}</strong>
                <span>Items processed from the session cart</span>
            </div>
            <div class="stat">
                <strong>₹{{ number_format($subtotal, 2) }}</strong>
                <span>Order subtotal before shipping and tax</span>
            </div>
            <div class="stat">
                <strong>{{ strtoupper($paymentMethod) }}</strong>
                <span>Selected payment method</span>
            </div>
        </div>

        <div class="actions" style="justify-content:center; margin-top: 28px;">
            <a class="cta" href="/">Back to store</a>
            <a class="ghost" href="/cart">Open cart</a>
        </div>
    </section>
@endsection