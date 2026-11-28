<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ustaw nowe hasło | Rejestr pracowników XYZ</title>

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

        /* Nawigacja */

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

        /* Główna zawartość */

        .auth-main {
            flex: 1;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* Karta ustawiania hasła */

        .reset-card {
            width: 100%;
            max-width: 460px;
            margin: auto;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .3);
        }

        .reset-header {
            padding: 32px 28px;
            text-align: center;
            background: linear-gradient(135deg, #263244, #1e3a5f);
            border-bottom: 1px solid #374151;
        }

        .reset-logo {
            width: 68px;
            height: 68px;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: rgba(59, 130, 246, .18);
            border: 1px solid rgba(96, 165, 250, .4);
            color: #93c5fd;
            font-size: 28px;
        }

        .reset-header h1 {
            margin: 0 0 9px;
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .reset-header p {
            margin: 0;
            color: #cbd5e1;
            font-size: .9rem;
            line-height: 1.6;
        }

        .reset-body {
            padding: 30px;
            background: #1f2937;
        }

        /* Formularz */

        .form-group {
            width: 100%;
            margin-bottom: 22px;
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

        .form-hint {
            margin-top: 9px;
            color: #9ca3af;
            font-size: .83rem;
            line-height: 1.5;
        }

        /* Przycisk */

        .reset-button {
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

        .reset-button:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .reset-footer {
            margin-top: 22px;
            padding-top: 19px;
            border-top: 1px solid #374151;
            text-align: center;
        }

        .reset-footer a {
            color: #60a5fa;
            font-size: .9rem;
            font-weight: 700;
            text-decoration: none;
        }

        .reset-footer a:hover {
            color: #93c5fd;
            text-decoration: underline;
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
                padding: 25px 14px;
            }

            .reset-header {
                padding: 26px 20px;
            }

            .reset-body {
                padding: 22px;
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

                <a href="{{ route('login') }}" class="nav-link-custom">
                    Logowanie
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="nav-link-custom">
                        Rejestracja
                    </a>
                @endif

            </div>

        </div>

    </nav>

    {{-- Formularz ustawiania nowego hasła --}}
    <main class="auth-main">

        <section class="reset-card">

            <div class="reset-header">

                <div class="reset-logo">
                    <i class="fas fa-lock"></i>
                </div>

                <h1>Ustaw nowe hasło</h1>

                <p>
                    Wprowadź nowe hasło i potwierdź je,
                    aby odzyskać dostęp do swojego konta.
                </p>

            </div>

            <div class="reset-body">

                <form method="POST" action="{{ route('password.update') }}">

                    @csrf

                    {{-- Token resetowania --}}
                    <input type="hidden" name="token" value="{{ $token }}">

                    {{-- Adres e-mail --}}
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
                                value="{{ $email ?? old('email') }}"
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

                    {{-- Nowe hasło --}}
                    <div class="form-group">

                        <label for="password">
                            Nowe hasło
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-lock"></i>

                            <input
                                id="password"
                                type="password"
                                class="form-input @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="Wpisz nowe hasło"
                                required
                                autocomplete="new-password"
                            >

                        </div>

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror

                        <div class="form-hint">
                            Użyj hasła zgodnego z wymaganiami bezpieczeństwa systemu.
                        </div>

                    </div>

                    {{-- Potwierdzenie hasła --}}
                    <div class="form-group">

                        <label for="password-confirm">
                            Powtórz nowe hasło
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-lock"></i>

                            <input
                                id="password-confirm"
                                type="password"
                                class="form-input"
                                name="password_confirmation"
                                placeholder="Wpisz ponownie nowe hasło"
                                required
                                autocomplete="new-password"
                            >

                        </div>

                    </div>

                    {{-- Zapis hasła --}}
                    <button type="submit" class="reset-button">
                        <i class="fas fa-save"></i>
                        Zapisz nowe hasło
                    </button>

                    <div class="reset-footer">

                        <a href="{{ route('login') }}">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Wróć do logowania
                        </a>

                    </div>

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