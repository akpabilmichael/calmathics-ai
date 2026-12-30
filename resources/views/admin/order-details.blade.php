@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="admin-page">
    <div class="admin-back">
        <a href="{{ route('admin.orders') }}" class="admin-btn admin-btn--outline">&larr; Back to orders</a>
    </div>

    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Order {{ $order->order_number }}</div>
            <h1 class="admin-title">Order Details</h1>
            <p class="admin-subtitle">Review the customer, delivery and payment information for this order.</p>
        </div>
        <div class="admin-actions">
            <span class="admin-badge {{ $order->order_status === 'delivered' ? 'admin-badge--success' : ($order->order_status === 'cancelled' ? 'admin-badge--danger' : ($order->order_status === 'processing' ? 'admin-badge--info' : 'admin-badge--neutral')) }}">
                {{ ucfirst($order->order_status) }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="admin-alert admin-alert--success">{{ session('success') }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Order information</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail">
                    <div class="admin-detail-label">Order number</div>
                    <div class="admin-detail-value">{{ $order->order_number }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Date</div>
                    <div class="admin-detail-value">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Product</div>
                    <div class="admin-detail-value">{{ $order->product }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Quantity</div>
                    <div class="admin-detail-value">{{ $order->quantity }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Customer information</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail">
                    <div class="admin-detail-label">Full name</div>
                    <div class="admin-detail-value">{{ $order->customer_name }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Phone number</div>
                    <div class="admin-detail-value">{{ $order->customer_phone }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Email address</div>
                    <div class="admin-detail-value">{{ $order->customer_email }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Country</div>
                    <div class="admin-detail-value">{{ $order->country }}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Delivery information</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-detail">
                <div class="admin-detail-label">Delivery address</div>
                <div class="admin-detail-value admin-detail-value--muted">{{ $order->delivery_address }}</div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Payment information</h2>
        </div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail">
                    <div class="admin-detail-label">Amount</div>
                    <div class="admin-detail-value admin-detail-value--large">GHS {{ number_format($order->amount, 2) }}</div>
                </div>
                <div class="admin-detail">
                    <div class="admin-detail-label">Payment status</div>
                    <div class="admin-detail-value">
                        @if($order->payment_status === 'paid')
                            <span class="admin-badge admin-badge--success">Paid</span>
                        @elseif($order->payment_status === 'failed')
                            <span class="admin-badge admin-badge--danger">Failed</span>
                        @else
                            <span class="admin-badge admin-badge--warning">{{ ucfirst($order->payment_status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Update order status</h2>
        </div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="admin-form-row">
                @csrf
                @method('PATCH')

                <div class="admin-field">
                    <label for="order_status">Order status</label>
                    <select id="order_status" name="order_status">
                        <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <button type="submit" class="admin-btn admin-btn--primary">Update status</button>
            </form>
        </div>
    </section>
</div>
@endsection
