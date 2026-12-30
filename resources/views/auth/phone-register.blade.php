<x-auth-shell
    eyebrow="Free student account"
    title="Create your account"
    subtitle="Register once with your phone number. Next time you only need the same number to sign in."
    :show-cookies="true"
>
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('phone.sendOtp') }}" method="POST" id="registerForm">
        @csrf
        <input type="hidden" name="source" value="{{ $source }}">

        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" name="name" id="name" class="field" placeholder="e.g. Ama Mensah" required value="{{ old('name') }}" autocomplete="name">
            @error('name')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="role">I am a</label>
            <select name="role" id="role" class="field" required>
                <option value="">Select account type</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
            </select>
            @error('role')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="country_code">Country</label>
            <select name="country_code" id="country_code" class="field" required onchange="updateDialCode()">
                <option value="">Choose your WAEC member country</option>
                @foreach($countries as $country)
                    <option value="{{ $country['code'] }}" data-dial="{{ $country['dial_code'] }}" {{ old('country_code') == $country['code'] ? 'selected' : '' }}>
                        {{ $country['name'] }} ({{ $country['dial_code'] }})
                    </option>
                @endforeach
            </select>
            @error('country_code')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone number</label>
            <div class="phone-row">
                <input type="text" name="dial_code" id="dial_code" class="field" readonly required value="{{ old('dial_code') }}" aria-label="Dial code">
                <input type="tel" name="phone" id="phone" class="field" placeholder="24 123 4567" required autocomplete="tel" inputmode="tel" value="{{ old('phone') }}">
            </div>
            @error('phone')<div class="error-text">{{ $message }}</div>@enderror
            @error('dial_code')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="school_name">School name <span style="text-transform:none;font-weight:500;">(optional)</span></label>
            <input type="text" name="school_name" id="school_name" class="field" placeholder="Your school" value="{{ old('school_name') }}" autocomplete="organization">
            @error('school_name')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <label class="check-row" for="terms">
            <input type="checkbox" name="terms" id="terms" value="1" required {{ old('terms') ? 'checked' : '' }}>
            <span>
                I agree to the
                <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener">Terms of Use</a>
                and
                <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener">Privacy Policy</a>,
                and I understand my phone number is used only to secure my CalMathics account.
            </span>
        </label>
        @error('terms')<div class="error-text">{{ $message }}</div>@enderror

        <button type="submit" class="submit-btn">Send my verification code</button>
    </form>

    <p class="form-foot">
        Already registered? <a href="{{ route('login') }}">Sign in with your number</a>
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
