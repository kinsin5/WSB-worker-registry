
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potwierdzenie adresu e-mail</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #111827;
            color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .verify-card {
            width: 100%;
            max-width: 460px;
            padding: 38px;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .brand {
            margin-bottom: 25px;
            color: #60a5fa;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        h1 {
            margin-bottom: 15px;
            color: #f9fafb;
            font-size: 25px;
        }

        p {
            color: #9ca3af;
            line-height: 1.6;
        }

        .email {
            margin: 20px 0;
            padding: 13px;
            overflow-wrap: anywhere;
            background: #111827;
            border: 1px solid #374151;
            border-radius: 8px;
            color: #60a5fa;
        }

        .success {
            margin: 15px 0;
            padding: 12px;
            background: #064e3b;
            border: 1px solid #047857;
            border-radius: 8px;
            color: #a7f3d0;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .logout {
            margin-top: 10px;
            background: transparent;
            border: 1px solid #4b5563;
            color: #d1d5db;
        }

        .logout:hover {
            background: #374151;
        }
    </style>
</head>
<body>

    <main class="verify-card">
        <div class="brand">REJESTR PRACOWNIKÓW XYZ</div>

        <h1>Potwierdź adres e-mail</h1>

        <p>
            Aby korzystać z systemu, musisz najpierw potwierdzić swój adres e-mail.
            Wysłaliśmy wiadomość na adres:
        </p>

        <div class="email">
            {{ auth()->user()->email }}
        </div>

        @if (session('resent'))
            <div class="success">
                Nowy link weryfikacyjny został wysłany na Twój adres e-mail.
            </div>
        @endif

        <p>
            Otwórz wiadomość i kliknij zawarty w niej link.
            Sprawdź również folder SPAM.
        </p>

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf
            <button type="submit">Wyślij link ponownie</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout">Wyloguj się</button>
        </form>
    </main>

</body>
</html>
