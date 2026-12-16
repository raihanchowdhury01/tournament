<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" type="image/x-icon">

    <title>RFF Tournament</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #8b5cf6;
            --primary-hover: #7c3aed;
            --dark-bg: #080d1a;
            --card-bg: #111a2e;
            --border-color: #26334d;
            --text-primary: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 15px;
            position: relative;
            overflow: hidden;
        }

        /* Background Effects */
        .auth-wrapper::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(139, 92, 246, 0.12);
            filter: blur(120px);
            border-radius: 50%;
            top: -150px;
            left: -100px;
        }

        .auth-wrapper::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(34, 197, 94, 0.08);
            filter: blur(120px);
            border-radius: 50%;
            bottom: -150px;
            right: -100px;
        }

        .auth-container {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 2;
        }

        /* Logo */
        .auth-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 75px;
            height: 75px;
            background: rgba(139, 92, 246, 0.12);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 22px;
            margin-bottom: 15px;
        }

        .auth-logo svg {
            width: 45px;
            height: 45px;
        }

        .auth-brand h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .auth-brand p {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
        }

        /* Auth Card */
        .auth-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .auth-card-header {
            margin-bottom: 25px;
        }

        .auth-card-header h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .auth-card-header p {
            color: var(--text-muted);
            font-size: 13px;
            margin: 0;
        }

        /* Form Elements */
        .form-label {
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            background: #0b1222;
            border: 1px solid var(--border-color);
            border-radius: 9px;
            padding: 12px 14px;
            color: var(--text-primary);
            font-size: 14px;
            transition: 0.2s ease;
        }

        .form-control:focus {
            background: #0b1222;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
            color: var(--text-primary);
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-check-input {
            background-color: #0b1222;
            border-color: var(--border-color);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* Buttons */
        .btn-auth {
            width: 100%;
            background: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 9px;
            padding: 12px;
            color: white;
            font-size: 14px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-auth:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            color: white;
            transform: translateY(-1px);
        }

        /* Links */
        .auth-link {
            color: #a78bfa;
            font-size: 13px;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link:hover {
            color: #c4b5fd;
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 12px;
        }

        /* Validation */
        .invalid-feedback {
            font-size: 12px;
        }

        .form-control.is-invalid {
            background-image: none;
        }

        @media (max-width: 576px) {
            .auth-wrapper {
                padding: 25px 15px;
            }

            .auth-card {
                padding: 25px 20px;
                border-radius: 14px;
            }

            .auth-brand h2 {
                font-size: 22px;
            }

            .auth-card-header h3 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

    <main class="auth-wrapper">

        <div class="auth-container">

            <!-- Brand -->
            {{-- <div class="auth-brand">

                <a href="/" class="auth-logo nav-link">
                    <span class="logo-icon">R</span>
                </a>

                <h2>RFF Tournament</h2>

                <p>Compete. Conquer. Become a Champion.</p>

            </div> --}}

            <!-- Authentication Card -->
            <div class="auth-card">

                {{ $slot }}

            </div>

            <!-- Footer -->
            <div class="auth-footer">
                &copy; {{ date('Y') }} RFF Tournament.
                All rights reserved.
            </div>

        </div>

    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
