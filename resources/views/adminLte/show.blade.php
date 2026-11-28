<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Szczegóły użytkownika | {{ $user->name }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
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

        .user-details-card {
            background-color: #1f2937;
            border: 1px solid #374151;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .user-details-card .card-header {
            background: linear-gradient(135deg, #263244, #1e3a5f);
            border-bottom: 1px solid #374151;
            padding: 20px 24px;
        }

        .user-details-card .card-title {
            color: #f9fafb;
            font-weight: 600;
        }

        .user-details-card .card-body {
            padding: 26px;
        }

        .user-details-table {
            margin-bottom: 0;
        }

        .user-details-table th {
            width: 35%;
            background-color: #263244 !important;
            color: #cbd5e1 !important;
            font-weight: 600;
        }

        .user-details-table td {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
        }

        .user-details-table th,
        .user-details-table td {
            border-color: #374151 !important;
            padding: 16px;
            vertical-align: middle;
        }

        .detail-icon {
            color: #60a5fa;
            width: 24px;
            margin-right: 8px;
        }

        .user-id {
            color: #93c5fd;
            font-weight: 600;
        }

        .role-badge,
        .verification-badge {
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .user-details-card .card-footer {
            background-color: #263244;
            border-top: 1px solid #374151;
            padding: 18px 26px;
        }

        .user-details-card .btn {
            border-radius: 7px;
            padding: 9px 17px;
            font-weight: 600;
        }

        .user-details-card .btn-warning {
            background-color: #d97706;
            border-color: #d97706;
            color: #fff;
        }

        .user-details-card .btn-warning:hover {
            background-color: #b45309;
            border-color: #b45309;
        }

        .user-details-card .btn-secondary {
            background-color: #4b5563;
            border-color: #4b5563;
            color: #fff;
        }

        .user-details-card .btn-secondary:hover {
            background-color: #374151;
            border-color: #374151;
        }

        .user-profile-icon {
            background-color: #263244;
            border: 1px solid #374151;
            border-radius: 50%;
            width: 65px;
            height: 65px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #60a5fa;
            font-size: 28px;
            margin-right: 16px;
        }

        @media (max-width: 576px) {
            .user-details-card .card-body {
                padding: 16px;
            }

            .user-details-card .card-footer {
                padding: 16px;
            }

            .user-details-table th {
                width: 42%;
            }

            .user-details-table th,
            .user-details-table td {
                padding: 11px;
                font-size: 0.9rem;
            }

            .user-details-card .card-footer .btn {
                display: block;
                width: 100%;
                margin: 6px 0 !important;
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
                            <i class="fas fa-user-circle mr-2"></i>
                            Szczegóły użytkownika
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
                                Szczegóły użytkownika
                            </li>

                        </ol>
                    </div>

                </div>

            </div>
        </section>

        {{-- Dane użytkownika --}}
        <section class="content">
            <div class="container-fluid">

                <div class="row justify-content-center">

                    <div class="col-lg-9 col-md-11">

                        <div class="card user-details-card">

                            {{-- Nagłówek karty --}}
                            <div class="card-header">
                                <div class="d-flex align-items-center">

                                    <div class="user-profile-icon">
                                        <i class="fas fa-user"></i>
                                    </div>

                                    <div>
                                        <h3 class="card-title mb-1">
                                            {{ $user->name }}
                                        </h3>

                                        <small class="text-light">
                                            Szczegółowe informacje o koncie użytkownika
                                        </small>
                                    </div>

                                </div>
                            </div>

                            {{-- Tabela informacji --}}
                            <div class="card-body">

                                <div class="table-responsive">

                                    <table class="table table-bordered user-details-table">

                                        <tbody>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-fingerprint detail-icon"></i>
                                                    ID użytkownika
                                                </th>

                                                <td>
                                                    <span class="user-id">
                                                        #{{ $user->id }}
                                                    </span>
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-user detail-icon"></i>
                                                    Nazwa użytkownika
                                                </th>

                                                <td>
                                                    <strong>
                                                        {{ $user->name }}
                                                    </strong>
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-envelope detail-icon"></i>
                                                    Adres e-mail
                                                </th>

                                                <td>
                                                    {{ $user->email }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-user-shield detail-icon"></i>
                                                    Rola
                                                </th>

                                                <td>

                                                    @switch($user->role)

                                                        @case('admin')
                                                            <span class="badge badge-danger role-badge">
                                                                <i class="fas fa-shield-alt mr-1"></i>
                                                                Administrator
                                                            </span>
                                                            @break

                                                        @case('supervisor')
                                                            <span class="badge badge-success role-badge">
                                                                <i class="fas fa-user-tie mr-1"></i>
                                                                Przełożony
                                                            </span>
                                                            @break

                                                        @case('employee')
                                                            <span class="badge badge-info role-badge">
                                                                <i class="fas fa-user mr-1"></i>
                                                                Pracownik
                                                            </span>
                                                            @break

                                                        @default
                                                            {{ $user->role }}

                                                    @endswitch

                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-calendar-plus detail-icon"></i>
                                                    Data utworzenia konta
                                                </th>

                                                <td>
                                                    {{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <i class="fas fa-envelope-open-text detail-icon"></i>
                                                    Potwierdzenie e-mail
                                                </th>

                                                <td>

                                                    @if ($user->email_verified_at)
                                                        <span class="badge badge-success verification-badge">
                                                            <i class="fas fa-check-circle mr-1"></i>
                                                            Potwierdzony
                                                        </span>

                                                        <small class="text-muted ml-2">
                                                            {{ $user->email_verified_at->format('d.m.Y H:i') }}
                                                        </small>
                                                    @else
                                                        <span class="badge badge-warning verification-badge">
                                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                                            Niepotwierdzony
                                                        </span>
                                                    @endif

                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                            {{-- Przyciski --}}
                            <div class="card-footer">

                                <a
                                    href="{{ route('users.edit', $user) }}"
                                    class="btn btn-warning"
                                >
                                    <i class="fas fa-edit mr-1"></i>
                                    Edytuj użytkownika
                                </a>

                                <a
                                    href="{{ route('dashboard.admin') }}"
                                    class="btn btn-secondary ml-2"
                                >
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Powrót
                                </a>

                            </div>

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