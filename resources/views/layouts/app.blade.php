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

    <!-- Team Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/team.css') }}">
    <link rel="stylesheet" href="{{ asset('css/paginate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        :root {
            --primary: #8b5cf6;
            --secondary: #22c55e;
            --dark-bg: #080d1a;
            --card-bg: #111a2e;
            --border-color: #26334d;
            --text-primary: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
            margin: 0;
        }

        /* Main Application */
        .app-wrapper {
            min-height: 100vh;
            background: var(--dark-bg);
        }

        /* Page Heading */
        .page-header {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 20px 0;
        }

        .page-header h1 {
            font-size: 23px;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }

        /* Main Content */
        .main-content {
            min-height: calc(100vh - 65px);
            padding: 25px 0 50px;
        }

        /* Bootstrap Form Customization */
        .form-control,
        .form-select {
            background-color: #0b1222;
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0b1222;
            border-color: var(--primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
        }

        .form-control::placeholder {
            color: #64748b;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
        }

        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 10px;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .page-header {
                padding: 16px 0;
            }

            .page-header h1 {
                font-size: 19px;
            }

            .main-content {
                padding: 18px 0 35px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    <div class="app-wrapper">

        <!-- Navigation -->
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="page-header">

                <div class="container">

                    {{ $header }}

                </div>

            </header>
        @endisset

        <!-- Page Content -->
        <main class="main-content">

            {{ $slot }}

        </main>

    </div>

    <!-- Bootstrap 5 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>

</html>
