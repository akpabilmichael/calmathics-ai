@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
@php
    $totalOrders = $orders->count();
    $paidOrders = $orders->where('payment_status', 'paid')->count();
    $pendingOrders = $orders->where('payment_status', 'pending')->count();
    $deliveredOrders = $orders->where('order_status', 'delivered')->count();
@endphp

<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">CalMathics Admin</div>
            <h1 class="admin-title">Orders</h1>
            <p class="admin-subtitle">Manage and track CalMathics Toolkit orders.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Orders Shown</div>
            <div class="admin-stat-value">{{ $totalOrders }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Paid</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ $paidOrders }}</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Pending Payment</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ $pendingOrders }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Delivered</div>
            <div class="admin-stat-value">{{ $deliveredOrders }}</div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter orders</h2>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.orders') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Order number, name, phone or email">
                </div>

                <div class="admin-field">
                    <label for="payment_status">Payment</label>
                    <select id="payment_status" name="payment_status">
                        <option value="">All payments</option>
                        <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <div class="admin-field">
                    <label for="order_status">Order status</label>
                    <select id="order_status" name="order_status">
                        <option value="">All statuses</option>
                        <option value="pending" {{ request('order_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('order_status') === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ request('order_status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('order_status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('order_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Filter</button>
                </div>
            </form>

            @if(request()->hasAny(['search', 'payment_status', 'order_status']))
                <div class="admin-filter-foot">
                    <a href="{{ route('admin.orders') }}" class="admin-card-link">Clear filters</a>
                </div>
            @endif
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Order List</h2>
            <span class="admin-muted">{{ $orders->count() }} order(s)</span>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Qty</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="admin-row-link">{{ $order->order_number }}</a>
                            </td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->customer_phone }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>GHS {{ number_format($order->amount, 2) }}</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="admin-badge admin-badge--success">Paid</span>
                                @elseif($order->payment_status === 'failed')
                                    <span class="admin-badge admin-badge--danger">Failed</span>
                                @else
                                    <span class="admin-badge admin-badge--warning">Pending</span>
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
                            <td colspan="8" class="admin-empty">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
