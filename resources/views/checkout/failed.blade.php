@extends('layouts.storefront', ['title' => 'EchoMart | Payment Failed'])

@section('content')
<style>
    .failed-shell {
        max-width: 580px;
        margin: 60px auto;
        padding: 0 24px 80px;
        text-align: center;
    }
    .failed-icon {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dc2626, #f87171);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        box-shadow: 0 8px 32px rgba(248, 113, 113, 0.3);
        animation: pop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes pop {
        from { transform: scale(0); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }
    .info-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 24px 28px;
        margin: 28px 0;
        text-align: left;
    }
    .help-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .help-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--line);
        font-size: 0.9rem;
        color: var(--muted);
    }
    .help-list li:last-child { border-bottom: none; }
    .help-list li .icon {
        font-size: 1.1rem;
        flex-shrink: 0;
        margin-top: 1px;
    }
</style>

<div class="failed-shell">
    <div class="failed-icon">
        <svg width="44" height="44" fill="none" viewBox="0 0 24 24">
            <path stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </div>

    <span class="eyebrow">Payment failed</span>
    <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 12px 0 8px;">Something went wrong</h1>
    <p class="lead" style="color: var(--muted);">
        {{ $error ?? 'Your payment could not be processed. Your cart has not been cleared.' }}
    </p>

    <div class="info-card">
        <p style="font-size: 0.78rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase; color: var(--muted); margin-bottom: 14px;">What to check</p>
        <ul class="help-list">
            <li>
                <span class="icon">💳</span>
                <span>Ensure your card/UPI has sufficient balance and is not expired.</span>
            </li>
            <li>
                <span class="icon">🔐</span>
                <span>If OTP was not received, check your registered mobile number.</span>
            </li>
            <li>
                <span class="icon">🌐</span>
                <span>A stable internet connection is required during payment.</span>
            </li>
            <li>
                <span class="icon">🔄</span>
                <span>Try a different payment method — UPI, Netbanking, or another card.</span>
            </li>
        </ul>
    </div>

    <div class="actions" style="justify-content: center; margin-top: 8px;">
        <a class="cta" href="{{ route('checkout.show') }}">Try Again</a>
        <a class="ghost" href="{{ route('cart.index') }}">Back to Cart</a>
    </div>

    <p style="font-size: 0.8rem; color: var(--muted); margin-top: 28px;">
        No money has been deducted. If you see a deduction, it will be automatically refunded within 5–7 business days.
    </p>
</div>
@endsection
