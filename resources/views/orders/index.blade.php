@extends('layouts.storefront', ['title' => 'EchoMart | My Orders'])

@section('content')
<style>
    .orders-shell {
        max-width: 860px;
        margin: 0 auto;
        padding: 36px 24px 80px;
    }

    .order-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 18px;
        overflow: hidden;
        margin-top: 18px;
        transition: box-shadow 0.25s, border-color 0.25s;
    }
    .order-card:hover {
        box-shadow: 0 12px 40px rgba(63, 32, 12, 0.10);
        border-color: rgba(200, 93, 46, 0.25);
    }

    .order-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 24px;
        border-bottom: 1px solid var(--line);
        background: var(--surface);
    }

    .order-id {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .order-id span {
        color: var(--fg, var(--text));
        font-size: 1rem;
    }

    .order-meta-row {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        white-space: nowrap;
    }
    .badge-green    { background: #dcfce7; color: #15803d; }
    .badge-yellow   { background: #fef9c3; color: #854d0e; }
    .badge-red      { background: #fee2e2; color: #b91c1c; }
    .badge-blue     { background: #dbeafe; color: #1d4ed8; }
    .badge-gray     { background: var(--line); color: var(--muted); }

    .order-amount {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--accent);
    }

    .order-date {
        font-size: 0.82rem;
        color: var(--muted);
    }

    .order-items {
        padding: 16px 24px;
    }

    .order-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--line);
        font-size: 0.9rem;
        gap: 12px;
    }
    .order-item-row:last-child { border-bottom: none; }

    .item-info { display: flex; align-items: center; gap: 12px; flex: 1; min-width: 0; }
    .item-dot {
        width: 34px; height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(200,93,46,0.18), rgba(141,61,26,0.08));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--accent);
        flex-shrink: 0;
    }
    .item-name-block { min-width: 0; }
    .item-name-block strong { display: block; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .item-name-block small  { color: var(--muted); font-size: 0.8rem; }
    .item-line-total { font-weight: 700; white-space: nowrap; color: var(--fg, var(--text)); }

    .order-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px;
        background: color-mix(in srgb, var(--accent) 4%, var(--bg));
        border-top: 1px solid var(--line);
        font-size: 0.85rem;
        color: var(--muted);
        flex-wrap: wrap;
        gap: 10px;
    }

    .empty-state {
        text-align: center;
        padding: 80px 24px;
    }
    .empty-icon {
        font-size: 4rem;
        margin-bottom: 18px;
    }

    .filter-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 26px;
        flex-wrap: wrap;
    }
    .filter-chip {
        padding: 7px 16px;
        border-radius: 99px;
        border: 1px solid var(--line);
        background: var(--surface);
        font-size: 0.83rem;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s, color 0.2s;
        text-decoration: none;
    }
    .filter-chip:hover,
    .filter-chip.active {
        border-color: var(--accent);
        background: color-mix(in srgb, var(--accent) 8%, var(--bg));
        color: var(--accent);
    }

    .summary-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 24px;
    }
    .strip-stat {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 16px 20px;
        text-align: center;
    }
    .strip-stat strong {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--accent);
        margin-bottom: 4px;
    }
    .strip-stat span { font-size: 0.8rem; color: var(--muted); }

    @media (max-width: 600px) {
        .order-header { flex-direction: column; align-items: flex-start; }
        .summary-strip { grid-template-columns: 1fr; }
        .order-meta-row { gap: 10px; }
    }
</style>

<div class="orders-shell">

    {{-- Page heading --}}
    <span class="eyebrow">Account</span>
    <h1 style="font-size: clamp(2rem, 4vw, 3rem); margin: 12px 0 0;">My Orders</h1>
    <p class="lead" style="margin-top: 8px;">Track and review all your past purchases.</p>

    @if ($orders->isNotEmpty())
        {{-- Summary strip --}}
        @php
            $totalSpent = $orders->sum('total_amount');
            $completedCount = $orders->where('payment_status', 'completed')->count();
            $codCount = $orders->where('payment_method', 'cod')->count();
        @endphp
        <div class="summary-strip">
            <div class="strip-stat">
                <strong>{{ $orders->count() }}</strong>
                <span>Total Orders</span>
            </div>
            <div class="strip-stat">
                <strong>₹{{ number_format($totalSpent, 0) }}</strong>
                <span>Total Spent</span>
            </div>
            <div class="strip-stat">
                <strong>{{ $completedCount }}</strong>
                <span>Paid Online</span>
            </div>
        </div>
    @endif

    {{-- Orders list --}}
    @forelse ($orders as $order)
        @php
            $statusBadge = match($order->payment_status) {
                'completed'   => ['class' => 'badge-green',  'icon' => '✓', 'label' => 'Paid'],
                'cod_pending' => ['class' => 'badge-yellow', 'icon' => '🏠', 'label' => 'COD Pending'],
                'pending'     => ['class' => 'badge-blue',   'icon' => '⏳', 'label' => 'Pending'],
                'failed'      => ['class' => 'badge-red',    'icon' => '✗', 'label' => 'Failed'],
                default       => ['class' => 'badge-gray',   'icon' => '?', 'label' => ucfirst($order->payment_status)],
            };
            $methodLabel = $order->payment_method === 'razorpay' ? 'Razorpay' : 'Cash on Delivery';
        @endphp

        <div class="order-card">
            {{-- Header --}}
            <div class="order-header">
                <div>
                    <div class="order-id">Order <span>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></div>
                    <div class="order-date" style="margin-top: 4px;">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                </div>

                <div class="order-meta-row">
                    <span class="badge {{ $statusBadge['class'] }}">
                        {{ $statusBadge['icon'] }} {{ $statusBadge['label'] }}
                    </span>
                    <span class="badge badge-gray">
                        {{ $methodLabel }}
                    </span>
                    <span class="order-amount">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            {{-- Items --}}
            <div class="order-items">
                @forelse ($order->items as $item)
                    <div class="order-item-row">
                        <div class="item-info">
                            <div class="item-dot">P{{ $item->product_id }}</div>
                            <div class="item-name-block">
                                <strong>Product #{{ $item->product_id }}</strong>
                                <small>Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</small>
                            </div>
                        </div>
                        <span class="item-line-total">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @empty
                    <p style="color: var(--muted); font-size: 0.88rem; margin: 8px 0;">No item details available.</p>
                @endforelse
            </div>

            {{-- Footer --}}
            <div class="order-footer">
                <span>
                    @if ($order->shipping_name)
                        📦 Deliver to: <strong>{{ $order->shipping_name }}</strong>
                        @if ($order->shipping_phone) · {{ $order->shipping_phone }} @endif
                    @endif
                </span>
                @if ($order->razorpay_payment_id)
                    <span>Txn: <code style="font-size:0.78rem; color:var(--muted);">{{ $order->razorpay_payment_id }}</code></span>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <div class="empty-icon">🛍️</div>
            <h2 style="font-size: 1.6rem; margin-bottom: 10px;">No orders yet</h2>
            <p class="lead" style="max-width: 420px; margin: 0 auto 28px;">Looks like you haven't placed any orders. Start shopping and your orders will appear here.</p>
            <div class="actions" style="justify-content: center;">
                <a class="cta" href="/">Shop Now</a>
                <a class="ghost" href="{{ route('collections.index') }}">Browse Collections</a>
            </div>
        </div>
    @endforelse

</div>
@endsection
