
<x-guest-layout>

    <style>
        .login-wrapper {
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 20%, rgba(139, 92, 246, .16), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(34, 197, 94, .10), transparent 35%),
                #080d1a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 16px;
            color: #f8fafc;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        /* Brand */
        .login-brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo {
            width: 62px;
            height: 62px;
            margin: 0 auto 14px;
            border-radius: 18px;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 900;
            box-shadow: 0 8px 30px rgba(139, 92, 246, .3);
        }

        .login-brand h1 {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 1px;
            margin: 0;
        }

        .login-brand h1 span {
            color: #a78bfa;
        }

        .login-brand p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        /* Login Card */
        .login-card {
            background: #111a2d;
            border: 1px solid #26334d;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .35);
        }

        .login-heading {
            margin-bottom: 25px;
        }

        .login-heading h2 {
            font-size: 24px;
            font-weight: 800;
            margin: 0;
        }

        .login-heading p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 7px;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            height: 49px;
            background: #0b1222;
            border: 1px solid #2c3a54;
            border-radius: 10px;
            padding: 0 14px;
            color: #f8fafc;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, .12);
        }

        .form-input::placeholder {
            color: #64748b;
        }

        .password-input {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a78bfa;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .field-error {
            color: #fb7185;
            font-size: 12px;
            margin-top: 6px;
        }

        /* Session Status */
        .session-status {
            padding: 11px 13px;
            background: rgba(34, 197, 94, .10);
            border: 1px solid rgba(34, 197, 94, .25);
            color: #4ade80;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* Remember & Forgot */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 20px 0;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 13px;
            cursor: pointer;
        }

        .remember-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #8b5cf6;
            cursor: pointer;
        }

        .forgot-link {
            color: #a78bfa;
            font-size: 12px;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #c4b5fd;
        }

        /* Button */
        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, .3);
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            color: #94a3b8;
            font-size: 13px;
        }

        .login-footer a {
            color: #a78bfa;
            font-weight: 700;
            text-decoration: none;
        }

        .login-footer a:hover {
            color: #c4b5fd;
        }

        .security-note {
            text-align: center;
            color: #64748b;
            font-size: 11px;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 19px;
            }

            .login-brand h1 {
                font-size: 24px;
            }

            .form-options {
                align-items: flex-start;
            }
        }
    </style>

    <div class="login-wrapper">

        <div class="login-container">

            <!-- Brand -->
            <div class="login-brand">

                <div class="login-logo">R</div>

                <h1>RFF <span>TOURNAMENT</span></h1>

                <p>Join the battlefield. Compete. Win.</p>

            </div>

            <!-- Login Card -->
            <div class="login-card">

                <div class="login-heading">

                    <h2>Welcome Back!</h2>

                    <p>Login to continue your esports journey.</p>

                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="session-status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    <!-- Email -->
                    <div class="form-group">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            placeholder="example@gmail.com"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Password -->
                    <div class="form-group">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-input password-input"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password', this)"
                            >
                                SHOW
                            </button>

                        </div>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-options">

                        <label for="remember_me" class="remember-label">

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="remember-checkbox"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            Remember me

                        </label>

                        @if (Route::has('password.request'))

                            <a
                                href="{{ route('password.request') }}"
                                class="forgot-link"
                            >
                                Forgot Password?
                            </a>

                        @endif

                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-button">
                        LOGIN TO ACCOUNT →
                    </button>

                </form>

                <!-- Register Link -->
                <div class="login-footer">

                    Don't have an account?

                    <a href="{{ route('register') }}">
                        Create Account
                    </a>

                </div>

            </div>

            <!-- Security Note -->
            <div class="security-note">
                Secure Login · RFF Tournament Platform
            </div>

        </div>

    </div>

    <!-- Password Toggle -->
    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);

            if (input.type === 'password') {

                input.type = 'text';
                button.textContent = 'HIDE';

            } else {

                input.type = 'password';
                button.textContent = 'SHOW';

            }
        }
    </script>

</x-guest-layout>