<x-site-page
    eyebrow="Checkout"
    title="Order received"
    description="Your CalMathics Toolkit order has been created. Complete payment to confirm delivery."
    :noindex="true"
>
    <style>
        .status-wrap { max-width: 1040px; margin: 0 auto; }
        .status-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, .75fr); gap: 20px; align-items: start; }
        .status-card { padding: 28px; border-radius: 18px; background: #fff; border: 1px solid var(--line); box-shadow: 0 30px 60px -50px rgba(9, 20, 45, 0.55); }
        .status-icon { width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center; margin-bottom: 16px; background: #FFF8E4; border: 1px solid #F3E3B4; color: #A97F12; }
        .status-icon svg { width: 27px; height: 27px; }
        .status-kicker { display: block; color: var(--blue-600); font-size: 10.5px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .status-card h2 { margin-top: 6px; font-size: clamp(23px, 3vw, 30px); }
        .status-card > p { margin-top: 9px; color: var(--muted); font-size: 14px; line-height: 1.7; }
        .order-number { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 18px 0; padding: 14px 16px; border: 1px solid #DCE6FB; border-radius: 12px; background: #F8FAFF; }
        .order-number span { color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .order-number strong { color: var(--blue-600); font-family: 'Sora', sans-serif; font-size: 18px; }
        .summary-list { display: grid; gap: 0; margin: 0; padding: 0; list-style: none; border-top: 1px solid var(--line); }
        .summary-list li { display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #EDF1F8; font-size: 13px; color: #33415C; }
        .summary-list li span:last-child { font-weight: 700; text-align: right; }
        .summary-list .total { color: var(--ink); font-size: 17px; font-weight: 800; }
        .summary-list .total span:last-child { color: var(--blue-600); font-family: 'Sora', sans-serif; }
        .pay-form { margin-top: 18px; }
        .pay-btn { width: 100%; min-height: 50px; border: 0; border-radius: 11px; cursor: pointer; background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; font: inherit; font-size: 14.5px; font-weight: 800; box-shadow: 0 18px 34px -18px rgba(69, 103, 183, 0.95); }
        .pay-btn:hover { transform: translateY(-1px); }
        .secure-line { display: flex; align-items: center; justify-content: center; gap: 7px; margin-top: 10px; color: var(--muted); font-size: 11.5px; }
        .secure-line svg { width: 14px; height: 14px; color: #2F8A5B; }
        .side-stack { display: grid; gap: 14px; }
        .side-card { padding: 20px; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
        .side-card h3 { font-size: 15px; }
        .side-card p { margin-top: 6px; color: var(--muted); font-size: 12.5px; line-height: 1.65; }
        .side-card ol { margin: 12px 0 0; padding-left: 18px; color: #33415C; font-size: 12.5px; line-height: 1.8; }
        .side-card--dark { color: #fff; background: linear-gradient(150deg, var(--navy-900), #12234A); border-color: rgba(255,255,255,.1); }
        .side-card--dark p { color: #A9B6D2; }
        .side-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; color: var(--gold-bright); font-size: 12.5px; font-weight: 700; }
        .error-box { margin-bottom: 18px; padding: 13px 15px; border-radius: 10px; background: #FFF4F1; border: 1px solid #F3C9C2; color: #8A2C1D; font-size: 13px; line-height: 1.6; }
        @media (max-width: 860px) {
            .status-grid { grid-template-columns: minmax(0, 1fr); }
            .side-stack { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 620px) {
            .status-card { padding: 20px; }
            .side-stack { grid-template-columns: minmax(0, 1fr); }
        }
    </style>

    <div class="status-wrap">
        <div class="status-grid">
            <section class="status-card">
                <div class="status-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                </div>

                <span class="status-kicker">Order received</span>
                <h2>Thank you, {{ $order->customer_name }}.</h2>
                <p>Your order has been created. Complete the secure Paystack payment below and we will begin preparing your toolkit.</p>

                @if(session('payment_error'))
                    <div class="error-box" style="margin-top:16px;">{{ session('payment_error') }}</div>
                @endif

                <div class="order-number">
                    <span>Order number</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <ul class="summary-list">
                    <li><span>Product</span><span>{{ $order->product }}</span></li>
                    <li><span>Quantity</span><span>{{ $order->quantity }}</span></li>
                    <li><span>Payment status</span><span>{{ $order->payment_status === 'paid' ? 'Paid' : 'Pending payment' }}</span></li>
                    <li class="total"><span>Total</span><span>GHS {{ number_format($order->amount, 2) }}</span></li>
                </ul>

                @if($order->payment_status !== 'paid')
                    <form method="POST" action="{{ $payUrl }}" class="pay-form">
                        @csrf
                        <button type="submit" class="pay-btn">Pay GHS {{ number_format($order->amount, 2) }}</button>
                    </form>
                    <div class="secure-line">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg>
                        Secure payment through Paystack. CalMathics does not store card details.
                    </div>
                @else
                    <p class="secure-line" style="margin-top:18px;color:#14624A;font-weight:700;">Payment has already been completed for this order.</p>
                @endif
            </section>

            <aside class="side-stack">
                <div class="side-card">
                    <h3>What happens next</h3>
                    <ol>
                        <li>Complete payment on Paystack.</li>
                        <li>We confirm your payment and prepare your toolkit.</li>
                        <li>We arrange delivery using the details you provided.</li>
                    </ol>
                </div>

                <div class="side-card side-card--dark">
                    <h3>Need help with payment?</h3>
                    <p>If the payment link or amount looks wrong, contact us before paying again.</p>
                    <a href="https://wa.me/233556391176" target="_blank" rel="noopener" class="side-link">Chat on WhatsApp &rarr;</a>
                </div>
            </aside>
        </div>
    </div>
</x-site-page>
