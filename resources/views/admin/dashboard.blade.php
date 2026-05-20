@extends('layouts.admin')

@section('content')
<style>
    .dash-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 32px;
    }
    .stat-card {
        background: var(--surface-strong);
        border: 1px solid var(--line);
        border-radius: 16px;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        position: relative;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(200, 93, 46, 0.12);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(200, 93, 46, 0.06);
        transform: translate(25px, -25px);
    }
    .stat-icon {
        font-size: 1.7rem;
        margin-bottom: 6px;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--accent);
        line-height: 1;
    }
    .stat-label {
        font-size: 0.82rem;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .stat-card.alert-card .stat-value { color: #dc6803; }
    .stat-card.success-card .stat-value { color: #16a34a; }

    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .recent-table {
        width: 100%;
        border-collapse: collapse;
    }
    .recent-table th {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        font-weight: 700;
        padding: 10px 14px;
        border-bottom: 2px solid var(--line);
        text-align: left;
    }
    .recent-table td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--line);
        font-size: 0.9rem;
    }
    .recent-table tr:last-child td { border-bottom: none; }
    .recent-table tr:hover td { background: rgba(200, 93, 46, 0.03); }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .pill-pending    { background: #fef9c3; color: #854d0e; }
    .pill-accepted   { background: #dbeafe; color: #1d4ed8; }
    .pill-processing { background: #ede9fe; color: #6d28d9; }
    .pill-shipped    { background: #e0f2fe; color: #0369a1; }
    .pill-delivered  { background: #dcfce7; color: #15803d; }
    .pill-cancelled  { background: #fee2e2; color: #b91c1c; }

    .view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--accent);
        font-weight: 700;
        font-size: 0.88rem;
        margin-top: 14px;
    }
    .view-all-link:hover { text-decoration: underline; }

    .quick-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }
    .quick-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        background: var(--accent);
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: opacity 0.2s, transform 0.2s;
    }
    .quick-btn:hover { opacity: 0.88; transform: translateY(-2px); }
    .quick-btn.outline {
        background: transparent;
        border: 2px solid var(--accent);
        color: var(--accent);
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="margin: 0; font-size: 1.7rem;">Dashboard</h1>
        <p style="margin: 4px 0 0; color: var(--muted); font-size: 0.88rem;">Welcome back! Here's what's happening in your store.</p>
    </div>
</div>

{{-- Quick Actions --}}
<div class="quick-actions">
    <a class="quick-btn" href="{{ route('admin.orders.index') }}">📦 View All Orders</a>
    <a class="quick-btn outline" href="{{ route('admin.orders.index') }}?status=pending">⏳ Pending Orders ({{ $stats['pending_orders'] }})</a>
    <a class="quick-btn outline" href="{{ route('admin.products.index') }}">🛍️ Products</a>
</div>

{{-- Stat Cards --}}
<div class="dash-grid">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-value">{{ $stats['total_orders'] }}</div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card alert-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $stats['pending_orders'] }}</div>
        <div class="stat-label">Pending Orders</div>
    </div>
    <div class="stat-card success-card">
        <div class="stat-icon">💰</div>
        <div class="stat-value">₹{{ number_format($stats['revenue'], 0) }}</div>
        <div class="stat-label">Online Revenue</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🛍️</div>
        <div class="stat-value">{{ $stats['total_products'] }}</div>
        <div class="stat-label">Products Listed</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value">{{ $stats['total_customers'] }}</div>
        <div class="stat-label">Customers</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-value">{{ $stats['cod_orders'] }}</div>
        <div class="stat-label">COD Orders</div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="card">
    <div class="section-title">🕐 Recent Orders</div>

    @if($recentOrders->isEmpty())
        <p style="color: var(--muted); text-align: center; padding: 24px 0;">No orders placed yet.</p>
    @else
        <table class="recent-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                    @php
                        $pillClass = 'pill-' . $order->order_status;
                        $statusLabel = \App\Models\Order::$orderStatuses[$order->order_status] ?? ucfirst($order->order_status);
                    @endphp
                    <tr>
                        <td><strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $order->user->name ?? '—' }}</td>
                        <td style="font-weight:700;">₹{{ number_format($order->total_amount, 0) }}</td>
                        <td>{{ $order->payment_method === 'razorpay' ? 'Razorpay' : 'COD' }}</td>
                        <td><span class="status-pill {{ $pillClass }}">{{ $statusLabel }}</span></td>
                        <td style="color:var(--muted); font-size:0.82rem;">{{ $order->created_at->format('d M, h:i A') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" style="color: var(--accent); font-weight:700; font-size:0.85rem;">View →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a class="view-all-link" href="{{ route('admin.orders.index') }}">View all orders →</a>
    @endif
</div>
@endsection
