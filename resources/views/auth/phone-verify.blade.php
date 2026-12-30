<x-auth-shell
    eyebrow="One-time verification"
    title="Enter your code"
    subtitle="We sent a 6-digit code to your phone. This is the only time you will need a code — after this, your number signs you in."
>
    @if (session('phone_auth'))
        <div class="phone-pill">
            {{ session('phone_auth.dial_code') }} {{ session('phone_auth.phone') }}
        </div>
    @endif

    @if (app()->environment('local'))
        <div class="alert alert-note" style="margin-top:16px;">
            @if (session('otp_dev_code'))
                <strong>Dev mode code:</strong> {{ session('otp_dev_code') }}
            @else
                <strong>Dev mode:</strong> check <code>storage/logs/laravel.log</code> for your code.
            @endif
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success" style="margin-top:16px;">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error" style="margin-top:16px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('phone.verify.submit') }}" method="POST" style="margin-top:18px;">
        @csrf

        <div class="form-group">
            <label for="code">Verification code</label>
            <input type="text" name="code" id="code" class="otp-input" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required autocomplete="one-time-code" autofocus>
        </div>

        <button type="submit" class="submit-btn submit-btn--gold">Verify and continue</button>
    </form>

    <div class="form-foot" style="margin-top:18px;">
        Didn't get the code?
        <form action="{{ route('phone.resend') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" style="border:0;background:none;padding:0;color:var(--blue-600);font-weight:700;cursor:pointer;">Resend it</button>
        </form>
    </div>

    <p class="form-foot" style="margin-top:10px;font-size:12px;">
        Wrong number? <a href="{{ route('phone.register') }}">Change it</a>
    </p>

    <script>
        const input = document.getElementById('code');

        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</x-auth-shell>
