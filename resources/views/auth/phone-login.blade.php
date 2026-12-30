<x-auth-shell
    eyebrow="Welcome back"
    title="Sign in with your phone"
    subtitle="Enter the phone number you registered with. No email or password needed."
>
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.phone') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="country_code">Country</label>
            <select id="country_code" class="field" required onchange="updateDialCode()">
                <option value="">Choose your WAEC member country</option>
                @foreach($countries as $country)
                    <option value="{{ $country['code'] }}" data-dial="{{ $country['dial_code'] }}" {{ (old('dial_code', $remembered['dial_code']) === $country['dial_code']) ? 'selected' : '' }}>
                        {{ $country['name'] }} ({{ $country['dial_code'] }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="phone">Phone number</label>
            <div class="phone-row">
                <input type="text" name="dial_code" id="dial_code" class="field" readonly required value="{{ old('dial_code', $remembered['dial_code']) }}" aria-label="Dial code">
                <input type="tel" name="phone" id="phone" class="field" placeholder="24 123 4567" required autocomplete="tel" inputmode="tel" autofocus value="{{ old('phone', $remembered['phone']) }}">
            </div>
            @error('phone')<div class="error-text">{{ $message }}</div>@enderror
            @error('dial_code')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <label class="check-row" for="remember" style="margin-top:4px;">
            <input type="checkbox" name="remember" id="remember" value="1">
            <span>Keep me signed in on this device</span>
        </label>

        <button type="submit" class="submit-btn">Sign in</button>
    </form>

    <div class="divider">New to CalMathics?</div>

    <p class="form-foot" style="margin-top:0;">
        <a href="{{ route('phone.register') }}">Create your free account</a> — it takes one OTP, then you are in.
    </p>

    <p class="form-foot" style="margin-top:14px;font-size:12px;">
        Staff and administrators sign in with email at <a href="{{ route('staff.login') }}">the staff portal</a>.
    </p>

    <script>
        function updateDialCode() {
            const select = document.getElementById('country_code');
            const dialInput = document.getElementById('dial_code');
            const selectedOption = select.options[select.selectedIndex];

            dialInput.value = selectedOption && selectedOption.dataset.dial
                ? selectedOption.dataset.dial
                : '';
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (!document.getElementById('dial_code').value) {
                updateDialCode();
            }
        });
    </script>
</x-auth-shell>
