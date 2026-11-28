<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $dashboardTitle }} | Rejestr pracowników XYZ</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        /* ==========================================
           GŁÓWNY MOTYW
        ========================================== */

        body,
        .wrapper,
        .content-wrapper,
        .content,
        .content-header {
            background-color: #111827 !important;
            color: #e5e7eb !important;
        }

        .content-wrapper {
            min-height: 100vh;
        }

        .content-header h1,
        .card-title {
            color: #f3f4f6 !important;
        }

        .breadcrumb {
            background: transparent !important;
        }

        .breadcrumb-item,
        .breadcrumb-item.active {
            color: #9ca3af !important;
        }

        .breadcrumb-item a {
            color: #60a5fa !important;
        }

        /* ==========================================
           GÓRNY PASEK
        ========================================== */

        .main-header.navbar {
            background-color: #1f2937 !important;
            border-bottom: 1px solid #374151 !important;
        }

        .main-header .nav-link {
            color: #e5e7eb !important;
        }

        .main-header .nav-link:hover {
            color: #60a5fa !important;
        }

        .main-header .navbar-nav form {
            margin-bottom: 0;
        }

        /* ==========================================
           MENU BOCZNE
        ========================================== */

        .main-sidebar {
            background-color: #172033 !important;
        }

        .main-sidebar .brand-link {
            background-color: #172033 !important;
            border-bottom: 1px solid #374151 !important;
            color: #f3f4f6 !important;
        }

        .sidebar .user-panel {
            border-bottom: 1px solid #374151 !important;
        }

        .sidebar .user-panel .info {
            color: #e5e7eb !important;
        }

        .nav-sidebar .nav-link {
            color: #cbd5e1 !important;
            border-radius: 6px;
            margin-bottom: 3px;
        }

        .nav-sidebar .nav-link:hover {
            background-color: #293548 !important;
            color: #ffffff !important;
        }

        .nav-sidebar .nav-link.active {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }

        .nav-header {
            color: #94a3b8 !important;
        }

        /* ==========================================
           KARTY
        ========================================== */

        .card {
            background-color: #1f2937 !important;
            border: 1px solid #374151 !important;
            border-radius: 10px;
            color: #e5e7eb !important;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.2);
            margin-bottom: 22px;
        }

        .card-header {
            background-color: #263244 !important;
            border-bottom: 1px solid #374151 !important;
            color: #f3f4f6 !important;
            padding: 15px 20px;
        }

        .card-body {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
        }

        .card-footer {
            background-color: #263244 !important;
            border-top: 1px solid #374151 !important;
            color: #e5e7eb !important;
        }

        /* ==========================================
           STATYSTYKI
        ========================================== */

        .stat-card {
            min-height: 130px;
        }

        .small-box {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .small-box.bg-info {
            background-color: #123b5c !important;
            color: #e0f2fe !important;
        }

        .small-box.bg-success {
            background-color: #123b2c !important;
            color: #bbf7d0 !important;
        }

        .small-box.bg-warning {
            background-color: #493713 !important;
            color: #fef3c7 !important;
        }

        .small-box.bg-danger {
            background-color: #451a1a !important;
            color: #fecaca !important;
        }

        .small-box .inner h3,
        .small-box .inner p {
            color: #f9fafb !important;
        }

        .small-box .icon {
            color: rgba(255, 255, 255, 0.18) !important;
        }

        .small-box-footer {
            background-color: rgba(0, 0, 0, 0.16) !important;
            color: #e5e7eb !important;
        }

        .small-box-footer:hover {
            background-color: rgba(0, 0, 0, 0.3) !important;
            color: #ffffff !important;
        }

        /* ==========================================
           TABELE
        ========================================== */

        .table {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #263244 !important;
            color: #cbd5e1 !important;
            border-color: #374151 !important;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table tbody td {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover td {
            background-color: #293548 !important;
            color: #ffffff !important;
        }

        /* ==========================================
           FORMULARZE
        ========================================== */

        .form-control,
        .custom-select {
            background-color: #111827 !important;
            border: 1px solid #4b5563 !important;
            color: #f3f4f6 !important;
            border-radius: 7px;
        }

        .form-control::placeholder {
            color: #9ca3af !important;
        }

        .form-control:focus,
        .custom-select:focus {
            background-color: #111827 !important;
            border-color: #3b82f6 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        }

        .form-control:disabled {
            background-color: #374151 !important;
            color: #d1d5db !important;
        }

        select option {
            background-color: #1f2937;
            color: #f3f4f6;
        }

        label {
            color: #e5e7eb !important;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .invalid-feedback {
            color: #fca5a5 !important;
        }

        .form-control.is-invalid {
            border-color: #ef4444 !important;
        }

        /* ==========================================
           PRZYCISKI
        ========================================== */

        .btn {
            border-radius: 7px;
        }

        .btn-primary {
            background-color: #2563eb !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
        }

        .btn-primary:hover {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
        }

        .btn-default {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
            color: #e5e7eb !important;
        }

        .btn-default:hover {
            background-color: #4b5563 !important;
            color: #ffffff !important;
        }

        .btn-secondary {
            background-color: #4b5563 !important;
            border-color: #4b5563 !important;
            color: #ffffff !important;
        }

        .btn-secondary:hover {
            background-color: #374151 !important;
            border-color: #374151 !important;
        }

        .btn-info {
            background-color: #0e7490 !important;
            border-color: #0e7490 !important;
            color: #ffffff !important;
        }

        .btn-info:hover {
            background-color: #155e75 !important;
            border-color: #155e75 !important;
        }

        .btn-danger {
            background-color: #b91c1c !important;
            border-color: #b91c1c !important;
            color: #ffffff !important;
        }

        .btn-danger:hover {
            background-color: #991b1b !important;
            border-color: #991b1b !important;
        }

        /* ==========================================
           KOMUNIKATY
        ========================================== */

        .alert-info {
            background-color: #123b5c !important;
            border-color: #256384 !important;
            color: #bae6fd !important;
        }

        .alert-success {
            background-color: #123b2c !important;
            border-color: #166534 !important;
            color: #bbf7d0 !important;
        }

        .alert-danger {
            background-color: #451a1a !important;
            border-color: #991b1b !important;
            color: #fecaca !important;
        }

        /* ==========================================
           ETYKIETY I BADGE
        ========================================== */

        .badge {
            padding: 6px 9px;
            border-radius: 5px;
        }

        .badge-info {
            background-color: #075985 !important;
            color: #e0f2fe !important;
        }

        .badge-success {
            background-color: #166534 !important;
            color: #dcfce7 !important;
        }

        .badge-danger {
            background-color: #991b1b !important;
            color: #fee2e2 !important;
        }

        .badge-secondary {
            background-color: #4b5563 !important;
            color: #f3f4f6 !important;
        }

        /* ==========================================
           PAGINACJA
        ========================================== */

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

        /* ==========================================
           WYKRESY
        ========================================== */

        .chart-container {
            position: relative;
            width: 100%;
            height: 300px;
            background-color: #1f2937;
        }

        /* ==========================================
           POZOSTAŁE
        ========================================== */

        .text-muted {
            color: #9ca3af !important;
        }

        .text-light {
            color: #cbd5e1 !important;
        }

        .main-footer {
            background-color: #1f2937 !important;
            border-top: 1px solid #374151 !important;
            color: #9ca3af !important;
        }

        .actions-cell {
            white-space: nowrap;
        }

        .actions-cell form {
            display: inline-block;
            margin: 2px;
        }

        .user-role-label {
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .card-tools {
                margin-top: 12px;
                width: 100%;
            }

            .card-tools form {
                width: 100%;
            }

            .card-tools .input-group {
                width: 100% !important;
            }

            .actions-cell {
                min-width: 220px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

@php
    $latestEntries = $latestEntries ?? collect();

    $chartLabels = $latestEntries->map(function ($entry) {
        $employeeName = $entry->employee->name ?? 'Pracownik';
        $date = $entry->work_date?->format('d.m');

        return $employeeName . ' (' . ($date ?? '') . ')';
    })->values();

    $chartHours = $latestEntries->pluck('hours')
        ->map(fn ($hours) => (float) $hours)
        ->values();
@endphp

<div class="wrapper">

    {{-- ==========================================
         GÓRNY PASEK
    ========================================== --}}

    <nav class="main-header navbar navbar-expand navbar-dark">

        <ul class="navbar-nav">

            <li class="nav-item">
                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#"
                   role="button"
                   aria-label="Pokaż menu">
                    <i class="fas fa-bars"></i>
                </a>
            </li>

            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('home') }}" class="nav-link">
                    Panel główny
                </a>
            </li>

        </ul>

        <ul class="navbar-nav ml-auto">

            <li class="nav-item d-flex align-items-center mr-2">
                <span class="nav-link">
                    <i class="fas fa-user-circle mr-1"></i>
                    {{ auth()->user()->name }}
                </span>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-link nav-link">
                        <i class="fas fa-sign-out-alt mr-1"></i>
                        Wyloguj się
                    </button>
                </form>
            </li>

        </ul>

    </nav>


    {{-- ==========================================
         MENU BOCZNE
    ========================================== --}}

    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="{{ route('home') }}" class="brand-link">
            <i class="fas fa-users-cog brand-image img-circle elevation-3 text-center pt-2"></i>

            <span class="brand-text font-weight-light">
                Rejestr pracowników
            </span>
        </a>

        <div class="sidebar">

            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">
                    <i class="fas fa-user-circle fa-2x text-muted"></i>
                </div>

                <div class="info">
                    <span class="d-block text-white">
                        {{ auth()->user()->name }}
                    </span>

                    <small class="text-muted">
                        {{ $roleLabel }}
                    </small>
                </div>

            </div>

            <nav class="mt-2">

                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('work-entries.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Historia godzin pracy</p>
                        </a>
                    </li>

                    @if (auth()->user()->hasRole([
                        \App\Models\User::ROLE_ADMIN,
                        \App\Models\User::ROLE_SUPERVISOR,
                    ]))

                        <li class="nav-item">
                            <a href="{{ route('work-entries.create') }}" class="nav-link">
                                <i class="nav-icon fas fa-plus-circle"></i>
                                <p>Dodaj godziny pracy</p>
                            </a>
                        </li>

                    @endif

                    @if (auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN))

                        <li class="nav-header">ADMINISTRACJA</li>

                        <li class="nav-item">
                            <a href="#users" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Użytkownicy</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#add-user" class="nav-link">
                                <i class="nav-icon fas fa-user-plus"></i>
                                <p>Dodaj użytkownika</p>
                            </a>
                        </li>

                    @endif

                </ul>

            </nav>
        </div>

    </aside>


    {{-- ==========================================
         GŁÓWNA ZAWARTOŚĆ
    ========================================== --}}

    <main class="content-wrapper">

        <section class="content-header">

            <div class="container-fluid">

                <div class="row mb-2">

                    <div class="col-sm-6">
                        <h1 class="m-0">
                            {{ $dashboardTitle }}
                        </h1>
                    </div>

                    <div class="col-sm-6">

                        <ol class="breadcrumb float-sm-right">

                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">
                                    Panel główny
                                </a>
                            </li>

                            <li class="breadcrumb-item active">
                                {{ $roleLabel }}
                            </li>

                        </ol>

                    </div>

                </div>

            </div>

        </section>


        <section class="content">

            <div class="container-fluid">

                {{-- Komunikat --}}
                <div class="alert alert-info">
                    <i class="{{ $dashboardIcon }} mr-2"></i>
                    {{ $dashboardMessage }}
                </div>

                {{-- Komunikaty systemowe --}}
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->has('delete'))
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first('delete') }}
                    </div>
                @endif


                {{-- ==========================================
                     PANEL ADMINISTRATORA
                ========================================== --}}

                @if (
                    auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN)
                    && isset($users)
                    && $users !== null
                )

                    {{-- Statystyki --}}
                    <div class="row">

                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-info stat-card">

                                <div class="inner">
                                    <h3>{{ $employeeCount }}</h3>
                                    <p>Pracownicy</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>

                                <a href="#users" class="small-box-footer">
                                    Zarządzaj użytkownikami
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>

                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-success stat-card">

                                <div class="inner">
                                    <h3>{{ $supervisorCount }}</h3>
                                    <p>Przełożeni</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>

                                <a href="#users" class="small-box-footer">
                                    Zarządzaj użytkownikami
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>

                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-warning stat-card">

                                <div class="inner">
                                    <h3>
                                        {{ number_format((float) $monthlyHours, 2, ',', ' ') }}
                                    </h3>

                                    <p>Godziny w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>

                                <span class="small-box-footer">
                                    Łączny czas pracy firmy
                                </span>

                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="small-box bg-danger stat-card">

                                <div class="inner">
                                    <h3>{{ $monthlyEntriesCount }}</h3>
                                    <p>Wpisy w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>

                                <span class="small-box-footer">
                                    Zapisane wpisy czasu pracy
                                </span>

                            </div>
                        </div>

                    </div>


                    {{-- Wykres i ostatnie wpisy --}}
                    <div class="row">

                        <div class="col-lg-7">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Ostatnie wpisy czasu pracy
                                    </h3>
                                </div>

                                <div class="card-body">

                                    @if ($latestEntries->isNotEmpty())

                                        <div class="chart-container">
                                            <canvas id="admin-hours-chart"></canvas>
                                        </div>

                                    @else

                                        <p class="text-muted text-center mb-0">
                                            Brak wpisów czasu pracy do wyświetlenia.
                                        </p>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-5">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-history mr-2"></i>
                                        Ostatnie wpisy
                                    </h3>
                                </div>

                                <div class="card-body p-0">

                                    <div class="table-responsive">

                                        <table class="table table-hover mb-0">

                                            <thead>
                                                <tr>
                                                    <th>Pracownik</th>
                                                    <th>Data</th>
                                                    <th>Godziny</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @forelse ($latestEntries as $entry)

                                                    <tr>

                                                        <td>
                                                            {{ $entry->employee->name ?? '—' }}
                                                        </td>

                                                        <td>
                                                            {{ $entry->work_date?->format('d.m.Y') ?? '—' }}
                                                        </td>

                                                        <td>
                                                            <span class="badge badge-info">
                                                                {{ number_format((float) $entry->hours, 2, ',', ' ') }} h
                                                            </span>
                                                        </td>

                                                    </tr>

                                                @empty

                                                    <tr>
                                                        <td colspan="3" class="text-center text-muted py-3">
                                                            Brak wpisów.
                                                        </td>
                                                    </tr>

                                                @endforelse

                                            </tbody>

                                        </table>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Zarządzanie użytkownikami --}}
                    <div class="card" id="users">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-users mr-2"></i>
                                Zarządzanie użytkownikami
                            </h3>

                            <div class="card-tools d-flex align-items-center flex-wrap">

                                <span class="mr-3">
                                    Łącznie: {{ $users->total() }}
                                </span>

                                <form action="{{ route('dashboard.admin') }}"
                                      method="GET"
                                      class="mb-0">

                                    <div class="input-group input-group-sm" style="width: 260px;">

                                        <input
                                            class="form-control"
                                            type="search"
                                            name="search"
                                            value="{{ request('search') }}"
                                            placeholder="Szukaj użytkownika..."
                                            aria-label="Szukaj użytkowników"
                                        >

                                        <div class="input-group-append">

                                            <button class="btn btn-default" type="submit">
                                                <i class="fas fa-search"></i>
                                            </button>

                                        </div>

                                    </div>

                                </form>

                            </div>
                        </div>

                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-hover mb-0">

                                    <thead>
                                        <tr>
                                            <th>Nazwa</th>
                                            <th>E-mail</th>
                                            <th>Rola</th>
                                            <th>Data utworzenia</th>
                                            <th>Akcje</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse ($users as $user)

                                            <tr>

                                                <td>
                                                    {{ $user->name }}
                                                </td>

                                                <td>
                                                    {{ $user->email }}
                                                </td>

                                                <td>

                                                    @if ($user->role === \App\Models\User::ROLE_ADMIN)

                                                        <span class="badge badge-danger user-role-label">
                                                            Administrator
                                                        </span>

                                                    @elseif ($user->role === \App\Models\User::ROLE_SUPERVISOR)

                                                        <span class="badge badge-success user-role-label">
                                                            Przełożony
                                                        </span>

                                                    @else

                                                        <span class="badge badge-info user-role-label">
                                                            Pracownik
                                                        </span>

                                                    @endif

                                                </td>

                                                <td>
                                                    {{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}
                                                </td>

                                                <td class="actions-cell">

                                                    <a href="{{ route('users.show', $user->id) }}"
                                                       class="btn btn-info btn-sm">

                                                        <i class="fas fa-eye"></i>
                                                        Szczegóły

                                                    </a>

                                                    <a href="{{ route('users.edit', $user->id) }}"
                                                       class="btn btn-default btn-sm">

                                                        <i class="fas fa-edit"></i>
                                                        Edytuj

                                                    </a>

                                                    <form action="{{ route('users.destroy') }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Czy na pewno chcesz usunąć tego użytkownika?');">

                                                        @csrf

                                                        <input
                                                            type="hidden"
                                                            name="id"
                                                            value="{{ $user->id }}"
                                                        >

                                                        <button class="btn btn-danger btn-sm" type="submit">
                                                            <i class="fas fa-trash"></i>
                                                            Usuń
                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    Brak użytkowników.
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </div>

                        {{-- Paginacja użytkowników --}}
                        @if ($users->hasPages())

                            <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">

                                <span class="text-muted mb-2 mb-md-0">
                                    Wyświetlono
                                    {{ $users->firstItem() }}–{{ $users->lastItem() }}
                                    z {{ $users->total() }}
                                </span>

                                <div class="btn-group">

                                    @if ($users->onFirstPage())

                                        <span class="btn btn-outline-secondary disabled">
                                            Poprzednia
                                        </span>

                                    @else

                                        <a class="btn btn-outline-secondary"
                                           href="{{ $users->previousPageUrl() }}">
                                            Poprzednia
                                        </a>

                                    @endif

                                    @if ($users->hasMorePages())

                                        <a class="btn btn-outline-secondary"
                                           href="{{ $users->nextPageUrl() }}">
                                            Następna
                                        </a>

                                    @else

                                        <span class="btn btn-outline-secondary disabled">
                                            Następna
                                        </span>

                                    @endif

                                </div>

                            </div>

                        @endif

                    </div>


                    {{-- Dodawanie użytkownika --}}
                    <div class="card" id="add-user">

                        <div class="card-header">

                            <h3 class="card-title">
                                <i class="fas fa-user-plus mr-2"></i>
                                Dodaj nowego użytkownika
                            </h3>

                        </div>

                        <form action="{{ route('users.store') }}" method="POST">

                            @csrf

                            <div class="card-body">

                                <div class="form-group">

                                    <label for="name">
                                        Nazwa użytkownika
                                    </label>

                                    <input
                                        class="form-control @error('name') is-invalid @enderror"
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        required
                                    >

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="form-group">

                                    <label for="email">
                                        E-mail
                                    </label>

                                    <input
                                        class="form-control @error('email') is-invalid @enderror"
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                    >

                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="form-group">

                                    <label for="password">
                                        Hasło
                                    </label>

                                    <input
                                        class="form-control @error('password') is-invalid @enderror"
                                        type="password"
                                        id="password"
                                        name="password"
                                        required
                                    >

                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="form-group">

                                    <label for="password_confirmation">
                                        Powtórz hasło
                                    </label>

                                    <input
                                        class="form-control"
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="role">
                                        Rola użytkownika
                                    </label>

                                    <select
                                        class="form-control @error('role') is-invalid @enderror"
                                        id="role"
                                        name="role"
                                        required
                                    >

                                        <option value="">
                                            Wybierz rolę
                                        </option>

                                        <option value="employee"
                                            @selected(old('role') === 'employee')>
                                            Pracownik
                                        </option>

                                        <option value="supervisor"
                                            @selected(old('role') === 'supervisor')>
                                            Przełożony
                                        </option>

                                    </select>

                                    @error('role')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <div class="card-footer">

                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus mr-1"></i>
                                    Utwórz użytkownika
                                </button>

                            </div>

                        </form>

                    </div>


                {{-- ==========================================
                     PANEL PRZEŁOŻONEGO
                ========================================== --}}

                @elseif (auth()->user()->hasRole(\App\Models\User::ROLE_SUPERVISOR))

                    {{-- Statystyki --}}
                    <div class="row">

                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-info stat-card">

                                <div class="inner">
                                    <h3>{{ $employeeCount }}</h3>
                                    <p>Liczba pracowników</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-users"></i>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-success stat-card">

                                <div class="inner">
                                    <h3>
                                        {{ number_format((float) $monthlyHours, 2, ',', ' ') }}
                                    </h3>

                                    <p>Godziny w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-warning stat-card">

                                <div class="inner">
                                    <h3>{{ $monthlyEntriesCount }}</h3>
                                    <p>Wpisy w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>

                            </div>
                        </div>

                    </div>


                    {{-- Wykres i ostatnie wpisy --}}
                    <div class="row">

                        <div class="col-lg-7">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Ostatnie wpisy czasu pracy
                                    </h3>
                                </div>

                                <div class="card-body">

                                    @if ($latestEntries->isNotEmpty())

                                        <div class="chart-container">
                                            <canvas id="supervisor-hours-chart"></canvas>
                                        </div>

                                    @else

                                        <p class="text-muted text-center mb-0">
                                            Brak wpisów czasu pracy do wyświetlenia.
                                        </p>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-5">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-history mr-2"></i>
                                        Ostatnie wpisy pracowników
                                    </h3>
                                </div>

                                <div class="card-body p-0">

                                    <div class="table-responsive">

                                        <table class="table table-hover mb-0">

                                            <thead>
                                                <tr>
                                                    <th>Pracownik</th>
                                                    <th>Data</th>
                                                    <th>Godziny</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @forelse ($latestEntries as $entry)

                                                    <tr>

                                                        <td>
                                                            {{ $entry->employee->name ?? '—' }}
                                                        </td>

                                                        <td>
                                                            {{ $entry->work_date?->format('d.m.Y') ?? '—' }}
                                                        </td>

                                                        <td>
                                                            {{ number_format((float) $entry->hours, 2, ',', ' ') }} h
                                                        </td>

                                                    </tr>

                                                @empty

                                                    <tr>
                                                        <td colspan="3" class="text-center text-muted py-3">
                                                            Brak wpisów.
                                                        </td>
                                                    </tr>

                                                @endforelse

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                {{-- ==========================================
                     PANEL PRACOWNIKA
                ========================================== --}}

                @else

                    {{-- Statystyki pracownika --}}
                    <div class="row">

                        <div class="col-lg-6 col-md-6">
                            <div class="small-box bg-info stat-card">

                                <div class="inner">
                                    <h3>
                                        {{ number_format((float) $monthlyHours, 2, ',', ' ') }}
                                    </h3>

                                    <p>Moje godziny w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-clock"></i>
                                </div>

                                <a href="{{ route('work-entries.index') }}"
                                   class="small-box-footer">
                                    Zobacz historię
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>

                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="small-box bg-success stat-card">

                                <div class="inner">
                                    <h3>{{ $monthlyEntriesCount }}</h3>
                                    <p>Moje wpisy w tym miesiącu</p>
                                </div>

                                <div class="icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>

                                <a href="{{ route('work-entries.index') }}"
                                   class="small-box-footer">
                                    Zobacz historię
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>

                            </div>
                        </div>

                    </div>


                    {{-- Wykres i historia pracownika --}}
                    <div class="row">

                        <div class="col-lg-7">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-bar mr-2"></i>
                                        Moje ostatnie wpisy
                                    </h3>
                                </div>

                                <div class="card-body">

                                    @if ($latestEntries->isNotEmpty())

                                        <div class="chart-container">
                                            <canvas id="employee-hours-chart"></canvas>
                                        </div>

                                    @else

                                        <p class="text-muted text-center mb-0">
                                            Nie masz jeszcze wpisów czasu pracy.
                                        </p>

                                    @endif

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-5">

                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-history mr-2"></i>
                                        Moja ostatnia aktywność
                                    </h3>
                                </div>

                                <div class="card-body p-0">

                                    <div class="table-responsive">

                                        <table class="table table-hover mb-0">

                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Godziny</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @forelse ($latestEntries as $entry)

                                                    <tr>

                                                        <td>
                                                            {{ $entry->work_date?->format('d.m.Y') ?? '—' }}
                                                        </td>

                                                        <td>
                                                            <span class="badge badge-info">
                                                                {{ number_format((float) $entry->hours, 2, ',', ' ') }} h
                                                            </span>
                                                        </td>

                                                    </tr>

                                                @empty

                                                    <tr>
                                                        <td colspan="2" class="text-center text-muted py-3">
                                                            Brak wpisów.
                                                        </td>
                                                    </tr>

                                                @endforelse

                                            </tbody>

                                        </table>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Dane konta --}}
                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-user-circle mr-2"></i>
                                Moje konto
                            </h3>
                        </div>

                        <div class="card-body">

                            <p class="mb-2">
                                <strong>Imię i nazwisko:</strong>
                                {{ auth()->user()->name }}
                            </p>

                            <p class="mb-0">
                                <strong>Adres e-mail:</strong>
                                {{ auth()->user()->email }}
                            </p>

                        </div>

                    </div>

                @endif

            </div>

        </section>

    </main>


    {{-- Stopka --}}
    <footer class="main-footer">

        <strong>Rejestr pracowników XYZ</strong>

        <div class="float-right d-none d-sm-inline-block">
            <b>Panel</b> 1.0
        </div>

    </footer>

</div>


{{-- ==========================================
     BIBLIOTEKI JAVASCRIPT
========================================== --}}

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('plugins/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>


{{-- ==========================================
     WYKRES CZASU PRACY
========================================== --}}

@if ($latestEntries->isNotEmpty())

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const isAdmin = @json(
                auth()->user()->hasRole(\App\Models\User::ROLE_ADMIN)
            );

            const isSupervisor = @json(
                auth()->user()->hasRole(\App\Models\User::ROLE_SUPERVISOR)
            );

            let chartId = 'employee-hours-chart';

            if (isAdmin) {
                chartId = 'admin-hours-chart';
            } else if (isSupervisor) {
                chartId = 'supervisor-hours-chart';
            }

            const canvas = document.getElementById(chartId);

            if (!canvas || typeof Chart === 'undefined') {
                return;
            }

            new Chart(canvas.getContext('2d'), {

                type: 'bar',

                data: {
                    labels: @json($chartLabels),

                    datasets: [{
                        label: 'Przepracowane godziny',
                        data: @json($chartHours),

                        backgroundColor: 'rgba(59, 130, 246, 0.65)',
                        borderColor: 'rgba(96, 165, 250, 1)',
                        borderWidth: 1
                    }]
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    legend: {
                        display: true,
                        labels: {
                            fontColor: '#cbd5e1'
                        }
                    },

                    scales: {

                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                fontColor: '#9ca3af'
                            },

                            gridLines: {
                                color: 'rgba(148, 163, 184, 0.12)'
                            },

                            scaleLabel: {
                                display: true,
                                labelString: 'Liczba godzin',
                                fontColor: '#cbd5e1'
                            }
                        }],

                        xAxes: [{
                            ticks: {
                                autoSkip: false,
                                fontColor: '#9ca3af'
                            },

                            gridLines: {
                                color: 'rgba(148, 163, 184, 0.08)'
                            }
                        }]
                    },

                    tooltips: {
                        backgroundColor: '#1f2937',
                        titleFontColor: '#ffffff',
                        bodyFontColor: '#e5e7eb',
                        borderColor: '#4b5563',
                        borderWidth: 1,

                        callbacks: {
                            label: function (tooltipItem) {
                                return 'Godziny: ' + tooltipItem.yLabel;
                            }
                        }
                    }

                }

            });

        });
    </script>

@endif

</body>
</html>