<x-site-page
    eyebrow="Payment complete"
    title="Payment confirmed"
    description="Your CalMathics Toolkit payment has been received. We are preparing your order."
    :noindex="true"
>
    <style>
        .paid-wrap { max-width: 1040px; margin: 0 auto; }
        .paid-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, .75fr); gap: 20px; align-items: start; }
        .paid-card { padding: 28px; border-radius: 18px; background: #fff; border: 1px solid var(--line); box-shadow: 0 30px 60px -50px rgba(9, 20, 45, 0.55); }
        .paid-icon { width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center; margin-bottom: 16px; background: #EAF8F1; border: 1px solid #B9E4CF; color: #14624A; }
        .paid-icon svg { width: 27px; height: 27px; }
        .paid-kicker { display: block; color: #14624A; font-size: 10.5px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .paid-card h2 { margin-top: 6px; font-size: clamp(23px, 3vw, 30px); }
        .paid-card > p { margin-top: 9px; color: var(--muted); font-size: 14px; line-height: 1.7; }
        .paid-number { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin: 18px 0; padding: 14px 16px; border: 1px solid #B9E4CF; border-radius: 12px; background: #F3FBF7; }
        .paid-number span { color: var(--muted); font-size: 10.5px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .paid-number strong { color: #14624A; font-family: 'Sora', sans-serif; font-size: 18px; }
        .paid-list { display: grid; gap: 0; margin: 0; padding: 0; list-style: none; border-top: 1px solid var(--line); }
        .paid-list li { display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #EDF1F8; font-size: 13px; color: #33415C; }
        .paid-list li span:last-child { font-weight: 700; text-align: right; }
        .paid-list .total { color: var(--ink); font-size: 17px; font-weight: 800; }
        .paid-list .total span:last-child { color: #14624A; font-family: 'Sora', sans-serif; }
        .paid-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
        .paid-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 11px 18px; border-radius: 10px; font-size: 13.5px; font-weight: 800; }
        .paid-btn--primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 16px 30px -18px rgba(69, 103, 183, 0.95); }
        .paid-btn--outline { border: 1px solid #C9D3E6; background: #fff; color: var(--blue-600); }
        .paid-side { display: grid; gap: 14px; }
        .paid-side .side-card { padding: 20px; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
        .paid-side h3 { font-size: 15px; }
        .paid-side p { margin-top: 6px; color: var(--muted); font-size: 12.5px; line-height: 1.65; }
        .paid-side--dark { color: #fff; background: linear-gradient(150deg, var(--navy-900), #12234A); border-color: rgba(255,255,255,.1); }
        .paid-side--dark p { color: #A9B6D2; }
        .paid-side a { display: inline-flex; margin-top: 10px; color: var(--gold-bright); font-size: 12.5px; font-weight: 700; }
        @media (max-width: 860px) {
            .paid-grid { grid-template-columns: minmax(0, 1fr); }
            .paid-side { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 620px) {
            .paid-card { padding: 20px; }
            .paid-side { grid-template-columns: minmax(0, 1fr); }
            .paid-actions .paid-btn { width: 100%; }
        }
    </style>

    <div class="paid-wrap">
        <div class="paid-grid">
            <section class="paid-card">
                <div class="paid-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg>
                </div>

                <span class="paid-kicker">Payment confirmed</span>
                <h2>Thank you, {{ $order->customer_name }}.</h2>
                <p>Your payment has been received successfully. We will now prepare your CalMathics Toolkit and arrange delivery using the information you provided.</p>

                <div class="paid-number">
                    <span>Order number</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <ul class="paid-list">
                    <li><span>Product</span><span>{{ $order->product }}</span></li>
                    <li><span>Quantity</span><span>{{ $order->quantity }}</span></li>
                    <li><span>Payment status</span><span>Paid</span></li>
                    <li class="total"><span>Amount paid</span><span>GHS {{ number_format($order->amount, 2) }}</span></li>
                </ul>

                <div class="paid-actions">
                    <a href="{{ route('toolkit') }}" class="paid-btn paid-btn--primary">Explore the toolkit</a>
                    <a href="{{ route('games.index') }}" class="paid-btn paid-btn--outline">Open learning games</a>
                </div>
            </section>

            <aside class="paid-side">
                <div class="side-card">
                    <h3>What happens next</h3>
                    <p>We process paid orders during working hours. Delivery arrangements will use the phone number and address from your checkout details.</p>
                </div>
                <div class="side-card paid-side--dark">
                    <h3>Keep your order number</h3>
                    <p>Save this page or note your order number in case you need to contact us about delivery.</p>
                    <a href="https://wa.me/233556391176" target="_blank" rel="noopener">Contact CalMathics &rarr;</a>
                </div>
            </aside>
        </div>
    </div>
</x-site-page>
