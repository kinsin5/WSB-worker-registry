<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        /* Główne tło aplikacji */
        body {
            background-color: #111827 !important;
            color: #e5e7eb !important;
        }

        #app {
            min-height: 100vh;
            background-color: #111827;
        }

        main {
            background-color: #111827 !important;
            min-height: calc(100vh - 58px);
        }

        /* Górny pasek */
        .app-navbar {
            background-color: #1f2937 !important;
            border-bottom: 1px solid #374151;
        }

        .app-navbar .navbar-brand,
        .app-navbar .nav-link {
            color: #e5e7eb !important;
        }

        .app-navbar .navbar-brand:hover,
        .app-navbar .nav-link:hover {
            color: #60a5fa !important;
        }

        .app-navbar .navbar-toggler {
            border-color: #4b5563;
        }

        .app-navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        /* Menu rozwijane */
        .dropdown-menu {
            background-color: #1f2937 !important;
            border: 1px solid #374151 !important;
        }

        .dropdown-item {
            color: #e5e7eb !important;
        }

        .dropdown-item:hover {
            background-color: #374151 !important;
            color: #ffffff !important;
        }

        /* Karty */
        .card {
            background-color: #1f2937 !important;
            border: 1px solid #374151 !important;
            color: #e5e7eb !important;
        }

        .card-header,
        .card-footer {
            background-color: #263244 !important;
            border-color: #374151 !important;
            color: #f3f4f6 !important;
        }

        .card-body {
            color: #e5e7eb !important;
        }

        /* Formularze */
        .form-control,
        .form-select {
            background-color: #111827 !important;
            border: 1px solid #4b5563 !important;
            color: #f3f4f6 !important;
        }

        .form-control::placeholder {
            color: #9ca3af !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        }

        input[type="month"],
        input[type="date"],
        input[type="time"] {
            color-scheme: dark;
        }

        /* Tabele */
        .table {
            --bs-table-color: #e5e7eb;
            --bs-table-bg: #1f2937;
            --bs-table-border-color: #374151;
            --bs-table-hover-bg: #293548;
            --bs-table-hover-color: #ffffff;
            color: #e5e7eb !important;
        }

        .table > thead > tr > th {
            background-color: #263244 !important;
            color: #cbd5e1 !important;
            border-color: #374151 !important;
        }

        .table > tbody > tr > td {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
        }

        .table > tbody > tr:hover > td {
            background-color: #293548 !important;
        }

        /* Przyciski */
        .btn-primary {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
        }

        .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        .btn-secondary {
            background-color: #4b5563 !important;
            border-color: #4b5563 !important;
            color: #fff !important;
        }

        /* Komunikaty */
        .alert-success {
            background-color: #123b2c !important;
            border-color: #166534 !important;
            color: #bbf7d0 !important;
        }

        .alert-info {
            background-color: #123b5c !important;
            border-color: #256384 !important;
            color: #bae6fd !important;
        }

        .alert-danger {
            background-color: #451a1a !important;
            border-color: #991b1b !important;
            color: #fecaca !important;
        }

        /* Teksty pomocnicze */
        .text-muted {
            color: #9ca3af !important;
        }

        .text-dark,
        .text-body {
            color: #e5e7eb !important;
        }

        /* Paginacja */
        .page-link {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
            color: #93c5fd !important;
        }

        .page-link:hover {
            background-color: #374151 !important;
            color: #ffffff !important;
        }

        .page-item.active .page-link {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }

        .page-item.disabled .page-link {
            background-color: #111827 !important;
            color: #6b7280 !important;
        }
    </style>
</head>

<body>
    <div id="app">

        <nav class="navbar navbar-expand-md navbar-dark app-navbar shadow-sm">
            <div class="container">

                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-users-cog mr-2"></i>
                    {{ config('app.name', 'Laravel') }}
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false"
                    aria-label="{{ __('Toggle navigation') }}"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav me-auto">
                    </ul>

                    <ul class="navbar-nav ms-auto">

                        @guest

                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        {{ __('Login') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        {{ __('Register') }}
                                    </a>
                                </li>
                            @endif

                        @else

                            <li class="nav-item dropdown">

                                <a
                                    id="navbarDropdown"
                                    class="nav-link dropdown-toggle"
                                    href="#"
                                    role="button"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    v-pre
                                >
                                    <i class="fas fa-user-circle mr-1"></i>
                                    {{ Auth::user()->name }}
                                </a>

                                <div
                                    class="dropdown-menu dropdown-menu-end"
                                    aria-labelledby="navbarDropdown"
                                >

                                    <a
                                        class="dropdown-item"
                                        href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();"
                                    >
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        {{ __('Logout') }}
                                    </a>

                                    <form
                                        id="logout-form"
                                        action="{{ route('logout') }}"
                                        method="POST"
                                        class="d-none"
                                    >
                                        @csrf
                                    </form>

                                </div>
                            </li>

                        @endguest

                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

    </div>
</body>
</html>