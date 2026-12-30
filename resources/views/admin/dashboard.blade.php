@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">CalMathics Admin</div>
            <h1 class="admin-title">Dashboard</h1>
            <p class="admin-subtitle">A quick view of toolkit orders, payments and fulfilment.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.orders') }}" class="admin-btn admin-btn--primary">Manage orders</a>
            <a href="{{ route('admin.users.index') }}" class="admin-btn admin-btn--outline">View users</a>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Total Orders</div>
            <div class="admin-stat-value">{{ $totalOrders }}</div>
            <div class="admin-stat-note">All toolkit orders</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Paid Orders</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ $paidOrders }}</div>
            <div class="admin-stat-note">Payment confirmed</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Pending Payments</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ $pendingPayments }}</div>
            <div class="admin-stat-note">Awaiting payment</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Processing Orders</div>
            <div class="admin-stat-value">{{ $processingOrders }}</div>
            <div class="admin-stat-note">Being prepared</div>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Delivered Orders</div>
            <div class="admin-stat-value">{{ $deliveredOrders }}</div>
            <div class="admin-stat-note">Completed deliveries</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Total Sales</div>
            <div class="admin-stat-value admin-stat-value--gold">GHS {{ number_format($totalSales, 2) }}</div>
            <div class="admin-stat-note">Paid sales value</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Toolkits Sold</div>
            <div class="admin-stat-value">{{ $totalToolkitsSold }}</div>
            <div class="admin-stat-note">Units paid for</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pending Sales</div>
            <div class="admin-stat-value">GHS {{ number_format($pendingSales, 2) }}</div>
            <div class="admin-stat-note">Value awaiting payment</div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Recent Orders</h2>
            <a href="{{ route('admin.orders') }}" class="admin-card-link">View all orders &rarr;</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="admin-row-link">{{ $order->order_number }}</a>
                            </td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>GHS {{ number_format($order->amount, 2) }}</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="admin-badge admin-badge--success">Paid</span>
                                @elseif($order->payment_status === 'failed')
                                    <span class="admin-badge admin-badge--danger">Failed</span>
                                @else
                                    <span class="admin-badge admin-badge--warning">{{ ucfirst($order->payment_status) }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="admin-badge {{ $order->order_status === 'delivered' ? 'admin-badge--success' : ($order->order_status === 'cancelled' ? 'admin-badge--danger' : ($order->order_status === 'processing' ? 'admin-badge--info' : 'admin-badge--neutral')) }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="admin-actions-row">
        <a href="{{ route('admin.orders') }}" class="admin-btn admin-btn--primary">Manage orders</a>
        <a href="{{ url('/') }}" class="admin-btn admin-btn--outline">View website</a>
    </div>
</div>
@endsection
