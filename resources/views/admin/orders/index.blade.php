@extends('layouts.admin')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 14px;
    }
    .stat-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    .mini-stat {
        background: var(--surface-strong);
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 14px 16px;
        text-align: center;
    }
    .mini-stat strong {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--accent);
        margin-bottom: 2px;
    }
    .mini-stat span { font-size: 0.76rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; font-weight: 600; }

    .filter-bar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        align-items: center;
    }
    .filter-chip {
        padding: 6px 14px;
        border-radius: 99px;
        border: 1.5px solid var(--line);
        background: var(--surface-strong);
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        text-decoration: none;
        transition: border-color 0.2s, color 0.2s, background 0.2s;
    }
    .filter-chip:hover,
    .filter-chip.active {
        border-color: var(--accent);
        color: var(--accent);
        background: rgba(200, 93, 46, 0.07);
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }
    .orders-table th {
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--muted);
        font-weight: 700;
        padding: 10px 14px;
        border-bottom: 2px solid var(--line);
        text-align: left;
        white-space: nowrap;
    }
    .orders-table td {
        padding: 13px 14px;
        border-bottom: 1px solid var(--line);
        font-size: 0.9rem;
        vertical-align: middle;
    }
    .orders-table tr:last-child td { border-bottom: none; }
    .orders-table tr:hover td { background: rgba(200, 93, 46, 0.03); }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .pill-pending    { background: #fef9c3; color: #854d0e; }
    .pill-accepted   { background: #dbeafe; color: #1d4ed8; }
    .pill-processing { background: #ede9fe; color: #6d28d9; }
    .pill-shipped    { background: #e0f2fe; color: #0369a1; }
    .pill-delivered  { background: #dcfce7; color: #15803d; }
    .pill-cancelled  { background: #fee2e2; color: #b91c1c; }

    .pay-pill-completed { background: #dcfce7; color: #15803d; }
    .pay-pill-cod_pending { background: #fef9c3; color: #854d0e; }
    .pay-pill-pending   { background: #e0f2fe; color: #0369a1; }
    .pay-pill-failed    { background: #fee2e2; color: #b91c1c; }

    .status-form {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .status-form select {
        padding: 5px 8px;
        border: 1px solid var(--line);
        border-radius: 7px;
        font-size: 0.83rem;
        background: var(--surface-strong);
        color: var(--text);
        cursor: pointer;
    }
    .update-btn {
        padding: 5px 12px;
        border-radius: 7px;
        background: var(--accent);
        color: white;
        border: none;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: opacity 0.2s;
    }
    .update-btn:hover { opacity: 0.85; }

    .view-link {
        color: var(--accent);
        font-weight: 700;
        font-size: 0.85rem;
        white-space: nowrap;
    }
    .view-link:hover { text-decoration: underline; }

    .empty-box {
        text-align: center;
        padding: 60px 20px;
        color: var(--muted);
    }
    .empty-box .emoji { font-size: 3rem; margin-bottom: 12px; }

    .pagination-wrap {
        margin-top: 18px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid var(--line);
        font-size: 0.82rem;
        color: var(--muted);
    }
    .pag-links { display: flex; gap: 4px; align-items: center; }
    .pag-btn {
        padding: 5px 11px;
        border-radius: 7px;
        border: 1px solid var(--line);
        background: var(--surface-strong);
        color: var(--text);
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: border-color .15s, background .15s;
        line-height: 1.4;
    }
    .pag-btn:hover { border-color: var(--accent); color: var(--accent); }
    .pag-btn.active {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }
    .pag-btn.disabled { opacity: .38; pointer-events: none; }
</style>

<div class="page-header">
    <div>
        <h1 style="margin: 0; font-size: 1.6rem;">Orders</h1>
        <p style="margin: 4px 0 0; color: var(--muted); font-size: 0.87rem;">Manage and update all customer orders</p>
    </div>
</div>

{{-- Stats Row --}}
<div class="stat-row">
    <div class="mini-stat">
        <strong>{{ $stats['total'] }}</strong>
        <span>Total</span>
    </div>
    <div class="mini-stat">
        <strong style="color: #854d0e;">{{ $stats['pending'] }}</strong>
        <span>Pending</span>
    </div>
    <div class="mini-stat">
        <strong style="color: #1d4ed8;">{{ $stats['accepted'] }}</strong>
        <span>Accepted</span>
    </div>
    <div class="mini-stat">
        <strong style="color: #15803d;">{{ $stats['delivered'] }}</strong>
        <span>Delivered</span>
    </div>
    <div class="mini-stat">
        <strong style="color: #16a34a;">₹{{ number_format($stats['revenue'], 0) }}</strong>
        <span>Revenue</span>
    </div>
</div>

{{-- Filter bar --}}
<div class="filter-bar">
    <span style="font-size:0.82rem; font-weight:700; color:var(--muted);">Filter:</span>
    <a href="{{ route('admin.orders.index') }}" class="filter-chip {{ !request('status') ? 'active' : '' }}">All</a>
    @foreach(\App\Models\Order::$orderStatuses as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
           class="filter-chip {{ request('status') === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="card" style="padding: 0; overflow: hidden;">
    @if($orders->isEmpty())
        <div class="empty-box">
            <div class="emoji">📭</div>
            <p style="font-size: 1rem; font-weight: 600;">No orders found</p>
            <p style="font-size: 0.85rem;">Try changing the filter above.</p>
        </div>
    @else
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Pay Status</th>
                    <th>Fulfillment</th>
                    <th>Update Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $pillClass    = 'pill-' . $order->order_status;
                        $payPillClass = 'pay-pill-' . $order->payment_status;
                        $statusLabel  = \App\Models\Order::$orderStatuses[$order->order_status] ?? ucfirst($order->order_status);
                    @endphp
                    <tr>
                        <td><strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>
                            <div style="font-weight:600;">{{ $order->user->name ?? '—' }}</div>
                            <div style="font-size:0.78rem; color:var(--muted);">{{ $order->shipping_phone ?? '' }}</div>
                        </td>
                        <td style="font-weight:800; color:var(--accent);">₹{{ number_format($order->total_amount, 0) }}</td>
                        <td>
                            <span style="font-size:0.82rem; font-weight:600;">
                                {{ $order->payment_method === 'razorpay' ? '💳 Razorpay' : '🏠 COD' }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill {{ $payPillClass }}">
                                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                            </span>
                        </td>
                        <td>
                            <span class="status-pill {{ $pillClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td>
                            <form method="POST"
                                  action="{{ route('admin.orders.updateStatus', $order) }}"
                                  class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="order_status">
                                    @foreach(\App\Models\Order::$orderStatuses as $key => $label)
                                        <option value="{{ $key }}" {{ $order->order_status === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="update-btn">Save</button>
                            </form>
                        </td>
                        <td style="color:var(--muted); font-size:0.8rem; white-space:nowrap;">
                            {{ $order->created_at->format('d M y') }}<br>
                            {{ $order->created_at->format('h:i A') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="view-link">Details →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">
            <span>
                Showing {{ $orders->firstItem() }}–{{ $orders->lastItem() }} of {{ $orders->total() }} orders
            </span>
            <div class="pag-links">
                {{-- Previous --}}
                @if($orders->onFirstPage())
                    <span class="pag-btn disabled">← Prev</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}" class="pag-btn">← Prev</a>
                @endif

                {{-- Page numbers --}}
                @foreach($orders->getUrlRange(max(1, $orders->currentPage()-2), min($orders->lastPage(), $orders->currentPage()+2)) as $page => $url)
                    <a href="{{ $url }}" class="pag-btn {{ $page == $orders->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach

                {{-- Next --}}
                @if($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}" class="pag-btn">Next →</a>
                @else
                    <span class="pag-btn disabled">Next →</span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
