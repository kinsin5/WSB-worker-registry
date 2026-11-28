<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Logowanie | Rejestr pracowników XYZ</title>

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            background: #111827;
            color: #e5e7eb;
            font-family: 'Nunito', sans-serif;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Górna nawigacja */

        .top-navbar {
            width: 100%;
            min-height: 64px;
            background: #1f2937;
            border-bottom: 1px solid #374151;
        }

        .nav-container {
            width: 100%;
            max-width: 1150px;
            min-height: 64px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: #f9fafb;
            text-decoration: none;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand:hover {
            color: #93c5fd;
        }

        .brand-mark {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #ffffff;
            border-radius: 9px;
            font-size: .85rem;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link-custom {
            display: inline-block;
            padding: 9px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 7px;
            font-size: .9rem;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link-custom:hover {
            background: #374151;
            color: #ffffff;
        }

        .nav-link-custom.active {
            background: #263244;
            color: #93c5fd;
        }

        /* Główna zawartość */

        .auth-main {
            flex: 1;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        /* Karta logowania */

        .login-card {
            width: 100%;
            max-width: 450px;
            margin: auto;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .3);
        }

        .login-header {
            padding: 34px 28px;
            text-align: center;
            background: linear-gradient(135deg, #263244, #1e3a5f);
            border-bottom: 1px solid #374151;
        }

        .login-logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 18px;
            background: rgba(59, 130, 246, .18);
            border: 1px solid rgba(96, 165, 250, .4);
            color: #93c5fd;
            font-size: 30px;
        }

        .login-header h1 {
            margin: 0 0 9px;
            color: #ffffff;
            font-size: 1.55rem;
            font-weight: 800;
        }

        .login-header p {
            margin: 0;
            color: #cbd5e1;
            font-size: .9rem;
            line-height: 1.6;
        }

        .login-body {
            padding: 32px;
            background: #1f2937;
        }

        /* Pola formularza */

        .form-group {
            width: 100%;
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            color: #e5e7eb;
            font-size: .92rem;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }

        .form-input {
            display: block;
            width: 100%;
            height: 49px;
            padding: 11px 14px 11px 43px;
            background: #111827;
            border: 1px solid #4b5563;
            border-radius: 8px;
            color: #ffffff;
            font-family: inherit;
            font-size: .93rem;
            outline: none;
            transition: .2s;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .form-input:focus {
            background: #111827;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .17);
        }

        .form-input.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            display: block;
            margin-top: 7px;
            color: #fca5a5;
            font-size: .85rem;
        }

        /* Zapamiętanie sesji */

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 2px 0 25px;
        }

        .remember-row input {
            width: 17px;
            height: 17px;
            margin: 0;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .remember-row label {
            margin: 0;
            color: #cbd5e1;
            font-size: .9rem;
            cursor: pointer;
        }

        /* Przycisk */

        .login-button {
            display: flex;
            width: 100%;
            min-height: 49px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 1px solid #2563eb;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .25);
        }

        .login-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .3);
        }

        /* Odzyskiwanie hasła */

        .login-footer {
            margin-top: 23px;
            padding-top: 20px;
            border-top: 1px solid #374151;
            text-align: center;
        }

        .login-footer a {
            color: #60a5fa;
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
        }

        .login-footer a:hover {
            color: #93c5fd;
            text-decoration: underline;
        }

        /* Komunikaty */

        .login-alert {
            margin-bottom: 22px;
            padding: 13px 15px;
            background: #123b5c;
            border: 1px solid #256384;
            border-radius: 8px;
            color: #bae6fd;
            font-size: .9rem;
        }

        /* Stopka */

        .page-footer {
            padding: 17px 20px;
            text-align: center;
            color: #64748b;
            font-size: .82rem;
            border-top: 1px solid #263244;
        }

        /* Ekrany mobilne */

        @media (max-width: 576px) {
            .nav-container {
                padding: 0 14px;
            }

            .nav-link-custom {
                padding: 8px 10px;
            }

            .auth-main {
                padding: 28px 14px;
            }

            .login-header {
                padding: 27px 20px;
            }

            .login-body {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    {{-- Nawigacja --}}
    <nav class="top-navbar">

        <div class="nav-container">

            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark">XYZ</span>
                <span>Rejestr pracowników</span>
            </a>

            <div class="nav-links">

                <a href="{{ route('login') }}"
                   class="nav-link-custom active">
                    Logowanie
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="nav-link-custom">
                        Rejestracja
                    </a>
                @endif

            </div>

        </div>

    </nav>

    {{-- Formularz logowania --}}
    <main class="auth-main">

        <section class="login-card">

            <div class="login-header">

                <div class="login-logo">
                    <i class="fas fa-users-cog"></i>
                </div>

                <h1>Witaj ponownie!</h1>

                <p>
                    Zaloguj się do systemu Rejestr pracowników XYZ.
                </p>

            </div>

            <div class="login-body">

                @if (session('status'))
                    <div class="login-alert">
                        <i class="fas fa-info-circle"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    {{-- E-mail --}}
                    <div class="form-group">

                        <label for="email">
                            Adres e-mail
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-envelope"></i>

                            <input
                                id="email"
                                type="email"
                                class="form-input @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Wpisz swój adres e-mail"
                                required
                                autocomplete="email"
                                autofocus
                            >

                        </div>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Hasło --}}
                    <div class="form-group">

                        <label for="password">
                            Hasło
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-lock"></i>

                            <input
                                id="password"
                                type="password"
                                class="form-input @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Wpisz swoje hasło"
                                required
                                autocomplete="current-password"
                            >

                        </div>

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Zapamiętaj mnie --}}
                    <div class="remember-row">

                        <input
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <label for="remember">
                            Zapamiętaj mnie
                        </label>

                    </div>

                    {{-- Przycisk logowania --}}
                    <button type="submit" class="login-button">

                        <i class="fas fa-sign-in-alt"></i>
                        Zaloguj się

                    </button>

                    {{-- Odzyskiwanie hasła --}}
                    @if (Route::has('password.request'))

                        <div class="login-footer">

                            <a href="{{ route('password.request') }}">
                                Nie pamiętasz hasła?
                            </a>

                        </div>

                    @endif

                </form>

            </div>

        </section>

    </main>

    <footer class="page-footer">
        Rejestr pracowników XYZ &copy; {{ date('Y') }}
    </footer>

</div>

</body>
</html>