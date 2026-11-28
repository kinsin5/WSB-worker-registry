<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edycja użytkownika | {{ $user->name }}</title>

    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        body {
            background-color: #111827;
            color: #e5e7eb;
        }

        .content-wrapper {
            background-color: #111827 !important;
            min-height: 100vh;
            margin-left: 0 !important;
        }

        .content-header h1 {
            color: #f3f4f6;
            font-weight: 600;
        }

        .breadcrumb {
            background: transparent;
        }

        .breadcrumb-item,
        .breadcrumb-item.active {
            color: #9ca3af;
        }

        .breadcrumb-item a {
            color: #60a5fa;
        }

        .edit-card {
            background-color: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .edit-card .card-header {
            background: linear-gradient(135deg, #263244, #1e3a5f);
            border-bottom: 1px solid #374151;
            padding: 20px 24px;
        }

        .edit-card .card-title {
            color: #f9fafb;
            font-weight: 600;
        }

        .edit-card .card-body {
            padding: 28px;
        }

        .edit-card label {
            color: #e5e7eb;
            font-weight: 600;
        }

        .edit-card .form-control {
            background-color: #111827;
            border: 1px solid #4b5563;
            color: #f3f4f6;
            border-radius: 7px;
            min-height: 40px;
        }

        .edit-card .form-control:focus {
            background-color: #111827;
            border-color: #3b82f6;
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .edit-card .form-control::placeholder {
            color: #9ca3af;
        }

        .edit-card .form-control:disabled {
            background-color: #374151;
            color: #d1d5db;
            opacity: 1;
        }

        .edit-card select.form-control option {
            background-color: #1f2937;
            color: #f3f4f6;
        }

        .edit-card .form-group {
            margin-bottom: 22px;
        }

        .edit-card .text-muted {
            color: #9ca3af !important;
        }

        .edit-card .invalid-feedback {
            color: #fca5a5;
        }

        .edit-card .form-control.is-invalid {
            border-color: #ef4444;
        }

        .edit-card .card-footer {
            background-color: #263244;
            border-top: 1px solid #374151;
            padding: 18px 28px;
        }

        .edit-card .btn {
            border-radius: 7px;
            padding: 9px 18px;
            font-weight: 600;
        }

        .edit-card .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .edit-card .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
        }

        .edit-card .btn-secondary {
            background-color: #4b5563;
            border-color: #4b5563;
            color: #ffffff;
        }

        .edit-card .btn-secondary:hover {
            background-color: #374151;
            border-color: #374151;
        }

        .admin-role-info {
            background-color: #263244;
            border: 1px solid #374151;
            border-radius: 7px;
            padding: 12px;
            color: #cbd5e1;
            margin-top: 8px;
        }

        @media (max-width: 576px) {
            .edit-card .card-body {
                padding: 20px;
            }

            .edit-card .card-footer {
                padding: 16px 20px;
            }

            .edit-card .card-footer .btn {
                display: block;
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>

<body class="hold-transition">

<div class="wrapper">

    <div class="content-wrapper">

        {{-- Nagłówek --}}
        <section class="content-header">
            <div class="container-fluid">

                <div class="row mb-3">
                    <div class="col-sm-6">
                        <h1>
                            <i class="fas fa-user-edit mr-2"></i>
                            Edycja użytkownika
                        </h1>
                    </div>

                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard.admin') }}">
                                    Panel administratora
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                Edycja użytkownika
                            </li>
                        </ol>
                    </div>
                </div>

            </div>
        </section>

        {{-- Formularz --}}
        <section class="content">
            <div class="container-fluid">

                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">

                        <div class="card edit-card">

                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-address-card mr-2"></i>
                                    Edytuj dane użytkownika
                                </h3>
                            </div>

                            <form action="{{ route('users.update', $user) }}"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <div class="card-body">

                                    {{-- Nazwa użytkownika --}}
                                    <div class="form-group">

                                        <label for="name">
                                            <i class="fas fa-user mr-1"></i>
                                            Nazwa użytkownika
                                        </label>

                                        <input
                                            class="form-control @error('name') is-invalid @enderror"
                                            type="text"
                                            id="name"
                                            name="name"
                                            value="{{ old('name', $user->name) }}"
                                            required
                                        >

                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    {{-- E-mail --}}
                                    <div class="form-group">

                                        <label for="email">
                                            <i class="fas fa-envelope mr-1"></i>
                                            E-mail
                                        </label>

                                        <input
                                            class="form-control @error('email') is-invalid @enderror"
                                            type="email"
                                            id="email"
                                            name="email"
                                            value="{{ old('email', $user->email) }}"
                                            required
                                        >

                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    {{-- Nowe hasło --}}
                                    <div class="form-group">

                                        <label for="password">
                                            <i class="fas fa-lock mr-1"></i>
                                            Nowe hasło
                                        </label>

                                        <input
                                            class="form-control @error('password') is-invalid @enderror"
                                            type="password"
                                            id="password"
                                            name="password"
                                            placeholder="Wpisz nowe hasło"
                                        >

                                        <small class="text-muted d-block mt-2">
                                            Pozostaw puste, jeśli nie chcesz zmieniać hasła.
                                        </small>

                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                    {{-- Potwierdzenie hasła --}}
                                    <div class="form-group">

                                        <label for="password_confirmation">
                                            <i class="fas fa-lock mr-1"></i>
                                            Powtórz nowe hasło
                                        </label>

                                        <input
                                            class="form-control"
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            placeholder="Powtórz nowe hasło"
                                        >

                                    </div>

                                    {{-- Rola --}}
                                    <div class="form-group">

                                        <label for="role">
                                            <i class="fas fa-user-shield mr-1"></i>
                                            Rola użytkownika
                                        </label>

                                        @if ($user->role === \App\Models\User::ROLE_ADMIN)

                                            <input
                                                type="text"
                                                class="form-control"
                                                value="Administrator"
                                                disabled
                                            >

                                            <input
                                                type="hidden"
                                                name="role"
                                                value="admin"
                                            >

                                            <div class="admin-role-info">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Rola administratora nie może być zmieniona
                                                w tym formularzu.
                                            </div>

                                        @else

                                            <select
                                                class="form-control @error('role') is-invalid @enderror"
                                                id="role"
                                                name="role"
                                                required
                                            >

                                                <option
                                                    value="employee"
                                                    @selected(old('role', $user->role) === 'employee')
                                                >
                                                    Pracownik
                                                </option>

                                                <option
                                                    value="supervisor"
                                                    @selected(old('role', $user->role) === 'supervisor')
                                                >
                                                    Przełożony
                                                </option>

                                            </select>

                                        @endif

                                        @error('role')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>

                                {{-- Przyciski --}}
                                <div class="card-footer">

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>
                                        Zapisz zmiany
                                    </button>

                                    <a href="{{ route('dashboard.admin') }}"
                                       class="btn btn-secondary ml-2">
                                        <i class="fas fa-times mr-1"></i>
                                        Anuluj
                                    </a>

                                </div>

                            </form>

                        </div>

                    </div>
                </div>

            </div>
        </section>

    </div>
</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

</body>
</html>