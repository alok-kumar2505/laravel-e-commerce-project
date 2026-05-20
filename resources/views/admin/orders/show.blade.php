@extends('layouts.admin')

@section('content')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 0.88rem;
        font-weight: 600;
        margin-bottom: 20px;
        transition: color 0.2s;
    }
    .back-link:hover { color: var(--accent); }

    .order-detail-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 20px;
        align-items: start;
    }

    .detail-card {
        background: var(--surface-strong);
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 18px;
    }
    .detail-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .detail-card-body {
        padding: 18px 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 9px 0;
        border-bottom: 1px solid var(--line);
        font-size: 0.9rem;
        gap: 12px;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .label { color: var(--muted); font-weight: 600; white-space: nowrap; }
    .info-row .value { font-weight: 700; text-align: right; }

    .item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 0;
        border-bottom: 1px solid var(--line);
        gap: 12px;
    }
    .item-row:last-child { border-bottom: none; }
    .item-dot {
        width: 36px; height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(200,93,46,0.18), rgba(141,61,26,0.08));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--accent);
        flex-shrink: 0;
    }
    .item-name { font-weight: 700; font-size: 0.9rem; }
    .item-sub { font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
    .item-total { font-weight: 800; color: var(--accent); white-space: nowrap; }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .pill-pending    { background: #fef9c3; color: #854d0e; }
    .pill-accepted   { background: #dbeafe; color: #1d4ed8; }
    .pill-processing { background: #ede9fe; color: #6d28d9; }
    .pill-shipped    { background: #e0f2fe; color: #0369a1; }
    .pill-delivered  { background: #dcfce7; color: #15803d; }
    .pill-cancelled  { background: #fee2e2; color: #b91c1c; }

    .pay-pill-completed   { background: #dcfce7; color: #15803d; }
    .pay-pill-cod_pending { background: #fef9c3; color: #854d0e; }
    .pay-pill-pending     { background: #e0f2fe; color: #0369a1; }
    .pay-pill-failed      { background: #fee2e2; color: #b91c1c; }

    .status-update-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .status-update-form select {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid var(--line);
        border-radius: 9px;
        font-size: 0.9rem;
        background: var(--surface-strong);
        color: var(--text);
        font-weight: 600;
        cursor: pointer;
        transition: border-color 0.2s;
    }
    .status-update-form select:focus { border-color: var(--accent); outline: none; }
    .save-btn {
        width: 100%;
        padding: 11px;
        border-radius: 9px;
        background: var(--accent);
        color: white;
        border: none;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.15s;
    }
    .save-btn:hover { opacity: 0.88; transform: translateY(-1px); }

    .order-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0 0;
        font-size: 1.1rem;
        font-weight: 800;
        border-top: 2px solid var(--line);
        margin-top: 8px;
    }
    .order-total-row .total-amount { color: var(--accent); font-size: 1.3rem; }
</style>

<a href="{{ route('admin.orders.index') }}" class="back-link">← Back to Orders</a>

@php
    $pillClass    = 'pill-' . $order->order_status;
    $payPillClass = 'pay-pill-' . $order->payment_status;
    $statusLabel  = \App\Models\Order::$orderStatuses[$order->order_status] ?? ucfirst($order->order_status);
@endphp

<div style="display:flex; align-items:center; gap:14px; margin-bottom: 22px; flex-wrap:wrap;">
    <h1 style="margin:0; font-size:1.6rem;">Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
    <span class="status-pill {{ $pillClass }}">{{ $statusLabel }}</span>
    <span class="status-pill {{ $payPillClass }}">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span>
    <span style="color:var(--muted); font-size:0.84rem; margin-left:auto;">
        Placed on {{ $order->created_at->format('d M Y, h:i A') }}
    </span>
</div>

<div class="order-detail-grid">

    {{-- LEFT column --}}
    <div>
        {{-- Items --}}
        <div class="detail-card">
            <div class="detail-card-header">🛍️ Order Items</div>
            <div class="detail-card-body">
                @forelse($order->items as $item)
                    <div class="item-row">
                        <div class="item-dot">P{{ $item->product_id }}</div>
                        <div style="flex:1; min-width:0;">
                            <div class="item-name">
                                {{ $item->product->name ?? 'Product #' . $item->product_id }}
                            </div>
                            <div class="item-sub">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</div>
                        </div>
                        <div class="item-total">₹{{ number_format($item->quantity * $item->price, 2) }}</div>
                    </div>
                @empty
                    <p style="color:var(--muted);">No item details available.</p>
                @endforelse

                <div class="order-total-row">
                    <span>Order Total</span>
                    <span class="total-amount">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Shipping Info --}}
        <div class="detail-card">
            <div class="detail-card-header">📍 Shipping Details</div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="label">Name</span>
                    <span class="value">{{ $order->shipping_name ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Phone</span>
                    <span class="value">{{ $order->shipping_phone ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Address</span>
                    <span class="value" style="max-width: 55%; word-break: break-word;">{{ $order->shipping_address ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="detail-card">
            <div class="detail-card-header">💳 Payment Info</div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="label">Method</span>
                    <span class="value">{{ $order->payment_method === 'razorpay' ? 'Razorpay (Online)' : 'Cash on Delivery' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="status-pill {{ $payPillClass }}">{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span>
                    </span>
                </div>
                @if($order->razorpay_payment_id)
                    <div class="info-row">
                        <span class="label">Payment ID</span>
                        <span class="value" style="font-family: monospace; font-size: 0.82rem;">{{ $order->razorpay_payment_id }}</span>
                    </div>
                @endif
                @if($order->razorpay_order_id)
                    <div class="info-row">
                        <span class="label">Razorpay Order</span>
                        <span class="value" style="font-family: monospace; font-size: 0.82rem;">{{ $order->razorpay_order_id }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT column: customer info + status update --}}
    <div>
        {{-- Customer --}}
        <div class="detail-card">
            <div class="detail-card-header">👤 Customer</div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="label">Name</span>
                    <span class="value">{{ $order->user->name ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Email</span>
                    <span class="value" style="font-size:0.82rem;">{{ $order->user->email ?? '—' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Member since</span>
                    <span class="value">{{ $order->user?->created_at?->format('M Y') ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="detail-card">
            <div class="detail-card-header">✏️ Update Order Status</div>
            <div class="detail-card-body">
                <p style="font-size:0.84rem; color:var(--muted); margin: 0 0 12px;">
                    Current status: <span class="status-pill {{ $pillClass }}">{{ $statusLabel }}</span>
                </p>
                <form method="POST"
                      action="{{ route('admin.orders.updateStatus', $order) }}"
                      class="status-update-form">
                    @csrf
                    @method('PATCH')
                    <select name="order_status" id="order_status">
                        @foreach(\App\Models\Order::$orderStatuses as $key => $label)
                            <option value="{{ $key }}" {{ $order->order_status === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="save-btn">💾 Update Status</button>
                </form>
            </div>
        </div>

        {{-- Order Meta --}}
        <div class="detail-card">
            <div class="detail-card-header">📋 Order Info</div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="label">Order ID</span>
                    <span class="value">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Placed</span>
                    <span class="value" style="font-size:0.83rem;">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Last Updated</span>
                    <span class="value" style="font-size:0.83rem;">{{ $order->updated_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
