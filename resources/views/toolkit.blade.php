<x-site-page
    eyebrow="The CalMathics toolkit"
    title="Everything you need to master the 991ES Plus"
    description="A physical toolkit with a 991ES Plus calculator, a WASSCE-aligned calculator textbook and a protective bag. The QR code pasted on the back of the calculator opens CalMathics AI and the WASSCE quiz games."
    :keywords="['CalMathics toolkit', 'Casio 991ES Plus price Ghana', 'WASSCE calculator textbook', 'scientific calculator for SHS']"
>
    <style>
        .tk-hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 0.92fr); gap: 26px; align-items: start; }
        .gallery { padding: 18px; }
        .main-image-wrap {
            display: grid; place-items: center;
            border-radius: 14px; background: #F5F8FF; border: 1px solid var(--line);
            min-height: 360px; padding: 18px;
        }
        .main-image { width: 100%; max-width: 460px; height: 320px; object-fit: contain; }
        .thumb-row { display: flex; gap: 10px; margin-top: 14px; }
        .thumbnail {
            width: 86px; height: 68px; object-fit: contain; cursor: pointer;
            border: 2px solid transparent; border-radius: 10px; background: #F5F8FF; padding: 6px;
            transition: border-color 0.2s ease;
        }
        .thumbnail.active { border-color: var(--blue); }

        .buy-card { padding: 26px; }
        .price-row { display: flex; align-items: baseline; gap: 10px; }
        .price { font-family: 'Sora', sans-serif; font-size: 34px; font-weight: 700; color: var(--ink); letter-spacing: -0.03em; }
        .price-note { color: var(--muted); font-size: 12.5px; }
        .stock-pill { display: inline-flex; align-items: center; gap: 7px; margin-top: 10px; padding: 5px 11px; border-radius: 999px; background: #EAF8F1; border: 1px solid #B9E4CF; color: #14624A; font-size: 11.5px; font-weight: 700; }
        .stock-pill .dot { width: 7px; height: 7px; border-radius: 50%; background: #1B7F5A; }
        .buy-card > p { margin-top: 14px; color: #33415C; font-size: 14px; line-height: 1.7; }
        .buy-actions { display: grid; gap: 10px; margin-top: 20px; }
        .buy-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 50px; border-radius: 11px;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff; font-size: 14.5px; font-weight: 700;
            box-shadow: 0 18px 34px -18px rgba(69, 103, 183, 0.95);
            transition: transform 0.2s ease;
        }
        .buy-btn:hover { transform: translateY(-1px); }
        .wa-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 48px; border-radius: 11px;
            background: #1FA855; color: #fff; font-size: 14px; font-weight: 700;
        }
        .wa-btn:hover { transform: translateY(-1px); }
        .buy-note { margin-top: 14px; color: var(--muted); font-size: 12px; line-height: 1.6; }

        .tk-includes { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-top: 24px; }
        .include-card { padding: 20px; border-radius: 15px; border: 1px solid var(--line); background: #fff; }
        .include-icon { width: 40px; height: 40px; border-radius: 11px; display: grid; place-items: center; background: var(--blue-soft); border: 1px solid #DCE5F8; color: var(--blue-600); }
        .include-card h3 { font-size: 15px; margin-top: 12px; }
        .include-card p { margin-top: 6px; color: var(--muted); font-size: 13px; line-height: 1.6; }

        .qr-note { margin-top: 24px; padding: 22px 24px; border-radius: 16px; background: linear-gradient(150deg, #0B1735, #12234A); border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 20px; align-items: center; }
        .qr-note h3 { font-size: 18px; }
        .qr-note p { margin-top: 6px; color: #A9B6D2; font-size: 13.5px; line-height: 1.7; max-width: 620px; }
        .qr-note a { padding: 11px 16px; border-radius: 10px; background: linear-gradient(135deg, #F5D274, var(--gold)); color: #231A05; font-size: 13px; font-weight: 800; white-space: nowrap; }

        @media (max-width: 900px) {
            .tk-hero { grid-template-columns: minmax(0, 1fr); }
            .tk-includes { grid-template-columns: minmax(0, 1fr); }
            .qr-note { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 560px) {
            .main-image { height: 240px; }
            .main-image-wrap { min-height: 280px; }
        }
    </style>

    <div class="tk-hero">
        <section class="gallery card" aria-label="Toolkit photos">
            <div class="main-image-wrap">
                <img id="mainProductImage" class="main-image" src="{{ asset('calmathics-toolkit-exterior.png') }}" alt="CalMathics toolkit box with the 991ES Plus calculator">
            </div>
            <div class="thumb-row">
                <img src="{{ asset('calmathics-toolkit-exterior.png') }}" class="thumbnail active" onclick="showImage(0)" alt="CalMathics toolkit exterior">
                <img src="{{ asset('calmathics-toolkit-interior.png') }}" class="thumbnail" onclick="showImage(1)" alt="CalMathics toolkit interior">
            </div>
        </section>

        <section class="buy-card card">
            <div class="price-row">
                <span class="price">GHS 320</span>
                <span class="price-note">one-time purchase</span>
            </div>
            <span class="stock-pill"><span class="dot"></span> In stock</span>

            <p>
                You are buying the <strong>physical toolkit</strong>: the 991ES Plus scientific calculator, a
                WASSCE-aligned calculator textbook and a protective bag. The QR code pasted on the back of the
                calculator opens CalMathics AI and the WASSCE quiz games free.
            </p>

            <div class="buy-actions">
                <a href="{{ route('checkout') }}" class="buy-btn">
                    Purchase toolkit — GHS 320
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </a>
                <a href="https://wa.me/233556391176?text=Hello%20CalMathics%2C%20I%20want%20to%20order%20the%20toolkit." class="wa-btn" target="_blank" rel="noopener">
                    Order on WhatsApp
                </a>
            </div>

            <p class="buy-note">
                Bulk and school orders are handled separately — see
                <a href="{{ route('bulk-orders') }}" style="color:var(--blue-600);font-weight:700;">bulk orders</a>.
                Prices are in Ghana cedis.
            </p>
        </section>
    </div>

    <div class="tk-includes">
        <article class="include-card">
            <span class="include-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2.5" width="16" height="19" rx="3"></rect><path d="M8 6.5h8M8 11h.01M12 11h.01M16 11h.01M8 15h.01M12 15h.01M16 15h.01M8 18.5h.01M12 18.5h.01M16 18.5h.01"></path></svg>
            </span>
            <h3>Standard scientific calculator with AI access</h3>
            <p>The 991ES Plus used throughout CalMathics. The QR code pasted on the back opens CalMathics AI and the learning games.</p>
        </article>

        <article class="include-card">
            <span class="include-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z"></path><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
            </span>
            <h3>WASSCE-aligned calculator textbook</h3>
            <p>Topic-by-topic coverage with the keystrokes, worked examples and exam-style practice for each syllabus area.</p>
        </article>

        <article class="include-card">
            <span class="include-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6z"></path><path d="M15 3v5h5"></path><path d="M9 12h7M9 16h5"></path></svg>
            </span>
            <h3>Protective bag for calculator or tablet</h3>
            <p>A padded bag for your calculator or tablet.</p>
        </article>
    </div>

    <div class="qr-note">
        <div>
            <h3>How to Access the Digital Service</h3>
            <p>
                The QR code is pasted on the back of the calculator. Scan it to open CalMathics AI and the WASSCE
                quiz games. Digital access is included; there is no subscription.
            </p>
        </div>
        <a href="{{ route('register') }}">Create a free account</a>
    </div>

    <script>
        const images = [
            "{{ asset('calmathics-toolkit-exterior.png') }}",
            "{{ asset('calmathics-toolkit-interior.png') }}"
        ];

        function showImage(index) {
            const main = document.getElementById('mainProductImage');
            const thumbs = document.querySelectorAll('.thumbnail');

            if (!main || !images[index]) {
                return;
            }

            main.src = images[index];

            thumbs.forEach(function (thumb, i) {
                thumb.classList.toggle('active', i === index);
            });
        }
    </script>
</x-site-page>
