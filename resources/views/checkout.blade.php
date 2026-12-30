<x-site-page
    eyebrow="Secure checkout"
    title="Get your CalMathics toolkit"
    description="Complete your details below to continue to payment. No account is required to purchase."
    :noindex="true"
>
    <style>
        .checkout-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 22px; align-items: start; }

        .product-card { padding: 22px; }
        .product-shot {
            display: grid; place-items: center;
            border-radius: 14px; background: #F5F8FF; border: 1px solid var(--line);
            padding: 18px; min-height: 260px;
        }
        .product-shot img { width: 100%; max-width: 380px; height: 240px; object-fit: contain; }
        .product-kicker { margin-top: 18px; color: var(--blue-600); font-size: 11.5px; font-weight: 800; letter-spacing: 0.09em; text-transform: uppercase; }
        .product-card h2 { margin-top: 6px; font-size: 24px; }
        .product-card > p { margin-top: 10px; color: #33415C; font-size: 14px; line-height: 1.75; }
        .includes { margin: 18px 0 0; padding: 0; list-style: none; display: grid; gap: 9px; }
        .includes li { position: relative; padding-left: 24px; color: #33415C; font-size: 13.5px; line-height: 1.6; }
        .includes li::before {
            content: '✓'; position: absolute; left: 0; top: 0;
            width: 17px; height: 17px; border-radius: 50%;
            display: grid; place-items: center;
            background: #EAF8F1; border: 1px solid #B9E4CF; color: #14624A;
            font-size: 10px; font-weight: 800; line-height: 1;
        }
        .bulk-note {
            margin-top: 18px; padding: 16px 18px; border-radius: 12px;
            background: #FFF9E8; border: 1px solid #F3E3B4;
        }
        .bulk-note h3 { font-size: 14px; }
        .bulk-note p { margin-top: 4px; color: #6E5204; font-size: 12.5px; line-height: 1.6; }
        .bulk-note .bulk-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            margin-top: 10px; padding: 11px 16px; border-radius: 9px;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff;
            font-size: 13px; font-weight: 800;
            box-shadow: 0 14px 26px -16px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .bulk-note .bulk-btn:hover { transform: translateY(-1px); box-shadow: 0 18px 30px -16px rgba(69, 103, 183, 1); }

        .details-card { padding: 24px; }
        .details-card > h2 { font-size: 18px; margin-bottom: 18px; }

        .form-group { margin-bottom: 15px; }
        .form-group > label {
            display: block; margin-bottom: 6px;
            color: var(--muted); font-size: 11.5px; font-weight: 700;
            letter-spacing: 0.05em; text-transform: uppercase;
        }
        .field {
            width: 100%; min-height: 46px; padding: 0 14px;
            border: 1px solid #CFD8E8; border-radius: 10px;
            background: #FBFCFE; color: var(--ink); font-size: 14px;
            font-family: inherit; outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        textarea.field { min-height: 104px; padding: 12px 14px; resize: vertical; line-height: 1.6; }
        .field::placeholder { color: #93A0B8; }
        .field:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }
        select.field { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235D6B8A' stroke-width='1.7' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 15px center; padding-right: 40px; }
        .hint { margin-top: 6px; color: var(--muted); font-size: 12px; line-height: 1.55; }

        .summary { margin-top: 20px; padding-top: 18px; border-top: 1px solid var(--line); }
        .summary h3 { font-size: 16px; margin-bottom: 14px; }
        .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 7px 0; color: #33415C; font-size: 13.5px; }
        .summary-total { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-top: 10px; padding-top: 14px; border-top: 1px solid var(--line); }
        .summary-total span:first-child { font-size: 15px; font-weight: 700; }
        .summary-total span:last-child { font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: var(--blue-600); letter-spacing: -0.02em; }

        .pay-btn {
            width: 100%; min-height: 50px; margin-top: 18px;
            border: 0; border-radius: 11px; cursor: pointer;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff; font-size: 14.5px; font-weight: 700;
            box-shadow: 0 18px 34px -18px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .pay-btn:hover { transform: translateY(-1px); box-shadow: 0 22px 40px -18px rgba(69, 103, 183, 0.95); }
        .secure-checkout {
            display: flex; align-items: flex-start; gap: 8px; justify-content: center;
            margin-top: 12px; color: var(--muted); font-size: 11.5px; line-height: 1.55; text-align: center;
        }
        .secure-checkout svg { width: 15px; height: 15px; flex-shrink: 0; margin-top: 1px; color: #2F8A5B; }

        @media (max-width: 900px) {
            .checkout-grid { grid-template-columns: minmax(0, 1fr); }
            .product-shot { order: -1; }
            .product-shot img { height: 200px; }
        }
    </style>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom:18px;padding:14px 16px;border-radius:10px;background:#FFF4F1;border:1px solid #F3C9C2;color:#8A2C1D;font-size:13px;line-height:1.7;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="checkout-grid">
            <!-- PRODUCT -->
            <section class="product-card card">
                <div class="product-shot">
                    <img src="{{ asset('calmathics-toolkit-exterior.png') }}" alt="CalMathics toolkit box with the 991ES Plus calculator">
                </div>

                <p class="product-kicker">WASSCE scientific calculator learning toolkit</p>
                <h2>CalMathics Toolkit</h2>
                <p>
                    A practical learning toolkit built around the 991ES Plus non-programmable scientific
                    calculator, to help students use their calculator confidently in WASSCE Mathematics.
                </p>

                <ul class="includes">
                    <li>991ES Plus non-programmable scientific calculator</li>
                    <li>WASSCE-aligned calculator textbook</li>
                    <li>Protective bag for calculator or tablet</li>
                    <li>QR code pasted on the back of the calculator for CalMathics AI and the quiz games</li>
                    <li>Designed for WASSCE Mathematics</li>
                </ul>

                <div class="bulk-note">
                    <h3>Ordering for a school or organisation?</h3>
                    <p>Discounts are available only for bulk and school orders. Contact CalMathics directly for institutional pricing and delivery arrangements.</p>
                    <a href="{{ route('bulk-orders') }}" class="bulk-btn">Bulk &amp; school orders &rarr;</a>
                </div>
            </section>

            <!-- DETAILS -->
            <section class="details-card card">
                <h2>Your details</h2>

                <div class="form-group">
                    <label for="customer_name">Full name</label>
                    <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required class="field" placeholder="Your full name" autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="customer_phone">Phone number</label>
                    <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required class="field" placeholder="e.g. 0551234567" autocomplete="tel" inputmode="tel">
                </div>

                <div class="form-group">
                    <label for="customer_email">Email address</label>
                    <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" required class="field" placeholder="you@example.com" autocomplete="email">
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <select name="country" id="country" required class="field">
                        <option value="">Select country</option>
                        <option value="Ghana" {{ old('country') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                        <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                        <option value="Sierra Leone" {{ old('country') == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                        <option value="The Gambia" {{ old('country') == 'The Gambia' ? 'selected' : '' }}>The Gambia</option>
                        <option value="Liberia" {{ old('country') == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="delivery_address">Delivery address</label>
                    <textarea name="delivery_address" id="delivery_address" rows="4" required class="field" placeholder="Enter your delivery address">{{ old('delivery_address') }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" max="50" required class="field">
                    <p class="hint">
                        Standard online orders are charged at the unit price. Bulk and school discounts are arranged separately.
                    </p>
                </div>

                <div class="summary">
                    <h3>Order summary</h3>

                    <div class="summary-row">
                        <span>Unit price</span>
                        <span>GHS 320.00</span>
                    </div>

                    <div class="summary-row">
                        <span>Quantity</span>
                        <span id="summaryQuantity">1</span>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">GHS 320.00</span>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span id="total">GHS 320.00</span>
                    </div>
                </div>

                <button type="submit" class="pay-btn">Continue to payment</button>

                <div class="secure-checkout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg>
                    <span>Secure checkout via Paystack. Your card details are not stored by CalMathics.</span>
                </div>

                <p class="hint" style="text-align:center;margin-top:12px;">
                    No account required to purchase.
                </p>
            </section>
        </div>
    </form>

    <script>
        const quantityInput = document.getElementById('quantity');
        const summaryQuantity = document.getElementById('summaryQuantity');
        const subtotalElement = document.getElementById('subtotal');
        const totalElement = document.getElementById('total');

        const unitPrice = 320;

        function updateOrderSummary() {
            let quantity = parseInt(quantityInput.value) || 1;

            if (quantity < 1) {
                quantity = 1;
            }

            const subtotal = unitPrice * quantity;

            summaryQuantity.textContent = quantity;
            subtotalElement.textContent = 'GHS ' + subtotal.toFixed(2);
            totalElement.textContent = 'GHS ' + subtotal.toFixed(2);
        }

        quantityInput.addEventListener('input', updateOrderSummary);

        updateOrderSummary();
    </script>
</x-site-page>
