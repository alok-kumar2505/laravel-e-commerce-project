@extends('layouts.storefront', ['title' => 'EchoMart | Order Confirmed'])

@section('content')
<style>
    .success-shell {
        max-width: 680px;
        margin: 60px auto;
        padding: 0 24px 80px;
        text-align: center;
    }
    .success-icon {
        width: 88px;
        height: 88px;
        border-radius: 50%;
        background: linear-gradient(135deg, #16a34a, #4ade80);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        box-shadow: 0 8px 32px rgba(74, 222, 128, 0.3);
        animation: pop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes pop {
        from { transform: scale(0); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }
    .order-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 28px;
        margin: 32px 0;
        text-align: left;
    }
    .order-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media (max-width: 500px) { .order-meta { grid-template-columns: 1fr; } }
    .meta-item label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 4px;
    }
    .meta-item span {
        font-size: 1rem;
        font-weight: 600;
        color: var(--fg);
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.04em;
    }
    .status-completed { background: #dcfce7; color: #16a34a; }
    .status-cod_pending { background: #fef9c3; color: #854d0e; }
    .item-line {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-top: 1px solid var(--line);
        font-size: 0.9rem;
    }
    .item-line:first-child { border-top: none; }
    .timeline {
        display: flex;
        gap: 0;
        margin: 28px 0 0;
        justify-content: center;
    }
    .t-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
    }
    .t-step::before {
        content: '';
        position: absolute;
        top: 14px;
        left: 50%;
        right: -50%;
        height: 2px;
        background: var(--line);
        z-index: 0;
    }
    .t-step:last-child::before { display: none; }
    .t-dot {
        width: 28px; height: 28px;
        border-radius: 50%;
        border: 2px solid var(--line);
        background: var(--bg);
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        margin-bottom: 8px;
    }
    .t-dot.done { background: #16a34a; border-color: #16a34a; color: #fff; }
    .t-dot.active { background: var(--accent); border-color: var(--accent); color: #fff; }
    .t-label { font-size: 0.72rem; color: var(--muted); text-align: center; line-height: 1.3; }
</style>

<div class="success-shell">
    <div class="success-icon">
        <svg width="44" height="44" fill="none" viewBox="0 0 24 24">
            <path stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <span class="eyebrow">Payment {{ $order && $order->payment_status === 'completed' ? 'confirmed' : 'received' }}</span>
    <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 12px 0 8px;">
        {{ $order && $order->payment_method === 'cod' ? 'Order Placed! 🎉' : 'Payment Successful! 🎉' }}
    </h1>
    <p class="lead" style="color: var(--muted);">
        @if ($order && $order->payment_method === 'cod')
            Your order has been placed successfully. Pay cash when your items arrive.
        @else
            Your payment was processed securely. We'll prepare your order shortly.
        @endif
    </p>

    @if ($order)
    <div class="order-card">
        <div class="order-meta">
            <div class="meta-item">
                <label>Order ID</label>
                <span>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="meta-item">
                <label>Amount</label>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
            <div class="meta-item">
                <label>Payment</label>
                <span>
                    @if ($order->payment_method === 'razorpay')
                        <span class="status-badge status-completed">✓ Paid via Razorpay</span>
                    @else
                        <span class="status-badge status-cod_pending">🏠 Cash on Delivery</span>
                    @endif
                </span>
            </div>
            <div class="meta-item">
                <label>Deliver To</label>
                <span>{{ $order->shipping_name }}</span>
            </div>
        </div>

        @if ($order->items && $order->items->count())
            <div style="margin-top: 16px;">
                <p style="font-size: 0.78rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase; color: var(--muted); margin-bottom: 10px;">Items Ordered</p>
                @foreach ($order->items as $item)
                    <div class="item-line">
                        <span style="color: var(--fg);">Product #{{ $item->product_id }} × {{ $item->quantity }}</span>
                        <span style="color: var(--muted);">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Order timeline --}}
    <div class="timeline">
        <div class="t-step">
            <div class="t-dot done">✓</div>
            <span class="t-label">Order<br>Placed</span>
        </div>
        <div class="t-step">
            <div class="t-dot active">📦</div>
            <span class="t-label">Preparing<br>Order</span>
        </div>
        <div class="t-step">
            <div class="t-dot">🚚</div>
            <span class="t-label">Out for<br>Delivery</span>
        </div>
        <div class="t-step">
            <div class="t-dot">🏠</div>
            <span class="t-label">Delivered</span>
        </div>
    </div>
    @endif

    <div class="actions" style="justify-content: center; margin-top: 36px;">
        <a class="cta" href="/">Continue Shopping</a>
        <a class="ghost" href="/collections">Browse Collections</a>
    </div>
</div>
@endsection
