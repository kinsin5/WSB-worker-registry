<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Rejestracja | Rejestr pracowników XYZ</title>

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
            padding: 35px 20px;
        }

        /* Karta rejestracji */

        .register-card {
            width: 100%;
            max-width: 490px;
            margin: auto;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, .3);
        }

        .register-header {
            padding: 30px 28px;
            text-align: center;
            background: linear-gradient(135deg, #263244, #1e3a5f);
            border-bottom: 1px solid #374151;
        }

        .register-logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: rgba(59, 130, 246, .18);
            border: 1px solid rgba(96, 165, 250, .4);
            color: #93c5fd;
            font-size: 27px;
        }

        .register-header h1 {
            margin: 0 0 8px;
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .register-header p {
            margin: 0;
            color: #cbd5e1;
            font-size: .9rem;
            line-height: 1.6;
        }

        .register-body {
            padding: 28px 32px;
            background: #1f2937;
        }

        /* Pola formularza */

        .form-group {
            width: 100%;
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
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
            height: 46px;
            padding: 10px 14px 10px 43px;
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
            margin-top: 6px;
            color: #fca5a5;
            font-size: .85rem;
        }

        /* Przycisk rejestracji */

        .register-button {
            display: flex;
            width: 100%;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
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

        .register-button:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .register-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .3);
        }

        /* Link do logowania */

        .register-footer {
            margin-top: 21px;
            padding-top: 19px;
            border-top: 1px solid #374151;
            text-align: center;
            color: #9ca3af;
            font-size: .9rem;
        }

        .register-footer a {
            color: #60a5fa;
            font-weight: 700;
            text-decoration: none;
        }

        .register-footer a:hover {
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

        /* Telefony */

        @media (max-width: 576px) {
            .nav-container {
                padding: 0 14px;
            }

            .nav-link-custom {
                padding: 8px 10px;
            }

            .auth-main {
                padding: 22px 14px;
                align-items: flex-start;
            }

            .register-header {
                padding: 25px 20px;
            }

            .register-body {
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

                <a href="{{ route('register') }}"
                   class="nav-link-custom active">
                    Rejestracja
                </a>

            </div>

        </div>

    </nav>

    {{-- Formularz rejestracji --}}
    <main class="auth-main">

        <section class="register-card">

            {{-- Nagłówek --}}
            <div class="register-header">

                <div class="register-logo">
                    <i class="fas fa-user-plus"></i>
                </div>

                <h1>Utwórz konto</h1>

                <p>
                    Wypełnij formularz, aby zarejestrować się w systemie.
                </p>

            </div>

            {{-- Pola formularza --}}
            <div class="register-body">

                <form method="POST" action="{{ route('register') }}">

                    @csrf

                    {{-- Nazwa użytkownika --}}
                    <div class="form-group">

                        <label for="name">
                            Imię i nazwisko
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-user"></i>

                            <input
                                id="name"
                                type="text"
                                class="form-input @error('name') is-invalid @enderror"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Wpisz swoje imię i nazwisko"
                                required
                                autocomplete="name"
                                autofocus
                            >

                        </div>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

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
                                placeholder="Utwórz hasło"
                                required
                                autocomplete="new-password"
                            >

                        </div>

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    {{-- Potwierdzenie hasła --}}
                    <div class="form-group">

                        <label for="password-confirm">
                            Powtórz hasło
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-lock"></i>

                            <input
                                id="password-confirm"
                                type="password"
                                class="form-input"
                                name="password_confirmation"
                                placeholder="Wpisz ponownie hasło"
                                required
                                autocomplete="new-password"
                            >

                        </div>

                    </div>

                    {{-- Przycisk --}}
                    <button type="submit" class="register-button">
                        <i class="fas fa-user-plus"></i>
                        Utwórz konto
                    </button>

                    {{-- Link do logowania --}}
                    <div class="register-footer">

                        Masz już konto?

                        <a href="{{ route('login') }}">
                            Zaloguj się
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