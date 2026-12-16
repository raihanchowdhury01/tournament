
<x-guest-layout>

    <style>
        .forgot-password-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            background: #080d1a;
            color: #f8fafc;
        }

        .forgot-card {
            width: 100%;
            max-width: 460px;
            background: #11182b;
            border: 1px solid #29344d;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }

        .forgot-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            border-radius: 20px;
            background: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
            font-size: 32px;
            border: 1px solid rgba(139, 92, 246, 0.25);
        }

        .forgot-title {
            color: #f8fafc;
            font-size: 27px;
            font-weight: 750;
            text-align: center;
            margin-bottom: 10px;
        }

        .forgot-description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
            margin-bottom: 28px;
        }

        .forgot-label {
            display: block;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .forgot-input {
            width: 100%;
            height: 50px;
            padding: 12px 15px;
            background: #0b1020;
            border: 1px solid #29344d;
            border-radius: 10px;
            color: #f8fafc;
            outline: none;
            transition: 0.25s;
        }

        .forgot-input::placeholder {
            color: #64748b;
        }

        .forgot-input:focus {
            background: #0b1020;
            color: #fff;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
        }

        .forgot-btn {
            width: 100%;
            height: 50px;
            margin-top: 22px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            transition: 0.25s;
        }

        .forgot-btn:hover {
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.25);
        }

        .forgot-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #a78bfa;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s;
        }

        .forgot-back:hover {
            color: #c4b5fd;
        }

        .forgot-alert {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #86efac;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .forgot-error {
            color: #f87171;
            font-size: 12px;
            margin-top: 7px;
        }

        @media (max-width: 480px) {
            .forgot-card {
                padding: 28px 22px;
            }

            .forgot-title {
                font-size: 23px;
            }
        }
    </style>

    <div class="forgot-password-page">
        <div class="forgot-card">

            <!-- Icon -->
            <div class="forgot-icon">
                <i class="bi bi-shield-lock"></i>
            </div>

            <!-- Heading -->
            <h2 class="forgot-title">Forgot Password?</h2>

            <p class="forgot-description">
                No worries! Enter your registered email address below.
                We'll send you a password reset link to recover your account.
            </p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="forgot-alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="forgot-label">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="forgot-input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="Enter your registered email"
                        required
                        autofocus
                        autocomplete="email"
                    >

                    @error('email')
                        <div class="forgot-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="forgot-btn">
                    <i class="bi bi-envelope me-2"></i>
                    Send Password Reset Link
                </button>
            </form>

            <!-- Back to Login -->
            <a href="{{ route('login') }}" class="forgot-back">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Login
            </a>

        </div>
    </div>

</x-guest-layout>
