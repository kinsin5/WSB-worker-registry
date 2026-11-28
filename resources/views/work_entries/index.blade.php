@extends('layouts.app')

@section('content')

<style>
    body {
        background-color: #111827 !important;
        color: #e5e7eb !important;
    }

    .work-history-page {
        color: #e5e7eb;
    }

    .work-history-page .card {
        background-color: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        color: #e5e7eb;
    }

    .work-history-page .card-header {
        background-color: #263244;
        border-bottom: 1px solid #374151;
        padding: 20px;
    }

    .work-history-page .card-header h4 {
        color: #f3f4f6;
        font-weight: 600;
    }

    .work-history-page .card-body {
        padding: 24px;
    }

    .work-history-page label {
        color: #d1d5db;
        font-weight: 500;
    }

    .work-history-page .form-control {
        background-color: #111827;
        border: 1px solid #4b5563;
        color: #f3f4f6;
        border-radius: 7px;
    }

    .work-history-page .form-control:focus {
        background-color: #111827;
        border-color: #3b82f6;
        color: #fff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .work-history-page .form-control::placeholder {
        color: #9ca3af;
    }

    .work-history-page input[type="month"] {
        color-scheme: dark;
    }

    .work-history-page .summary-box {
        background: linear-gradient(135deg, #123b5c, #164e63);
        border: 1px solid #256384;
        border-radius: 10px;
        padding: 18px 22px;
        color: #e0f2fe;
    }

    .work-history-page .summary-box strong {
        color: #fff;
    }

    .work-history-page .table-responsive {
        border-radius: 8px;
    }

    .work-history-page .table {
        color: #e5e7eb;
        margin-bottom: 0;
        border-color: #374151;
    }

    .work-history-page .table thead th {
        background-color: #263244;
        color: #cbd5e1;
        border-color: #374151;
        padding: 14px;
        white-space: nowrap;
        font-weight: 600;
    }

    .work-history-page .table tbody td {
        background-color: #1f2937;
        border-color: #374151;
        padding: 14px;
        vertical-align: middle;
    }

    .work-history-page .table tbody tr:hover td {
        background-color: #293548;
    }

    .work-history-page .comment-box {
        background-color: #111827;
        border: 1px solid #374151;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 10px;
    }

    .work-history-page .comment-content {
        color: #e5e7eb;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .work-history-page .comment-meta {
        color: #9ca3af;
        display: block;
        margin-top: 7px;
        font-size: 0.8rem;
    }

    .work-history-page .no-comments {
        color: #9ca3af;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .work-history-page .btn-primary {
        background-color: #2563eb;
        border-color: #2563eb;
        border-radius: 7px;
    }

    .work-history-page .btn-primary:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
    }

    .work-history-page .btn-secondary {
        background-color: #4b5563;
        border-color: #4b5563;
        color: #fff;
        border-radius: 7px;
    }

    .work-history-page .btn-secondary:hover {
        background-color: #374151;
        border-color: #374151;
    }

    .work-history-page .alert-success {
        background-color: #123b2c;
        border: 1px solid #166534;
        color: #bbf7d0;
    }

    .work-history-page .alert-info {
        background-color: #123b5c;
        border: 1px solid #256384;
        color: #bae6fd;
    }

    .work-history-page .alert-danger {
        background-color: #451a1a;
        border: 1px solid #991b1b;
        color: #fecaca;
    }

    .work-history-page .text-muted {
        color: #9ca3af !important;
    }

    .work-history-page .invalid-feedback {
        color: #fca5a5;
    }

    .work-history-page .is-invalid {
        border-color: #ef4444;
    }

    .work-history-page .pagination {
        margin-top: 20px;
        gap: 5px;
    }

    .work-history-page .page-link {
        background-color: #1f2937;
        border-color: #374151;
        color: #93c5fd;
        border-radius: 6px;
    }

    .work-history-page .page-link:hover {
        background-color: #374151;
        color: #fff;
    }

    .work-history-page .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    .work-history-page .page-item.disabled .page-link {
        background-color: #111827;
        border-color: #374151;
        color: #6b7280;
    }

    @media (max-width: 768px) {
        .work-history-page .card-body {
            padding: 16px;
        }

        .work-history-page .card-header {
            padding: 16px;
        }

        .work-history-page .table {
            min-width: 750px;
        }
    }
</style>

<div class="work-history-page">
    <div class="container py-4">

        <div class="card">

            {{-- Nagłówek --}}
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

                <h4 class="mb-0">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Historia godzin pracy
                </h4>

                @if (auth()->user()->hasRole(['admin', 'supervisor']))
                    <a href="{{ route('work-entries.create') }}"
                       class="btn btn-primary mt-2 mt-md-0">

                        <i class="fas fa-plus mr-1"></i>
                        Dodaj godziny
                    </a>
                @endif

            </div>

            <div class="card-body">

                {{-- Filtrowanie miesiąca --}}
                <form action="{{ route('work-entries.index') }}"
                      method="GET"
                      class="mb-4">

                    <div class="row align-items-end">

                        <div class="col-md-4">
                            <label for="month" class="form-label">
                                <i class="fas fa-calendar mr-1"></i>
                                Wybierz miesiąc:
                            </label>

                            <input
                                type="month"
                                name="month"
                                id="month"
                                class="form-control @error('month') is-invalid @enderror"
                                value="{{ $selectedMonth }}"
                                required
                            >

                            @error('month')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-1"></i>
                                Pokaż
                            </button>

                            <a href="{{ route('work-entries.index') }}"
                               class="btn btn-secondary">
                                <i class="fas fa-sync-alt mr-1"></i>
                                Bieżący miesiąc
                            </a>

                        </div>

                    </div>
                </form>

                {{-- Podsumowanie --}}
                <div class="summary-box mb-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div>
                            <div class="mb-1">
                                <i class="fas fa-clock mr-2"></i>
                                <strong>Suma godzin w wybranym miesiącu</strong>
                            </div>

                            <div class="h3 mb-0">
                                {{ number_format((float) $monthlyHours, 2, ',', ' ') }}
                                <small>godz.</small>
                            </div>
                        </div>

                        <i class="fas fa-chart-line fa-3x d-none d-sm-block"
                           style="opacity: 0.35;"></i>

                    </div>

                </div>

                {{-- Komunikaty --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabela historii --}}
                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>
                                    <i class="fas fa-calendar-day mr-1"></i>
                                    Data pracy
                                </th>

                                <th>
                                    <i class="fas fa-user mr-1"></i>
                                    Pracownik
                                </th>

                                <th>
                                    <i class="fas fa-clock mr-1"></i>
                                    Liczba godzin
                                </th>

                                <th>
                                    <i class="fas fa-user-edit mr-1"></i>
                                    Wprowadził
                                </th>

                                <th>
                                    <i class="fas fa-comments mr-1"></i>
                                    Komentarze
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($entries as $entry)

                                <tr>

                                    <td>
                                        {{ $entry->work_date->format('d.m.Y') }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $entry->employee->name }}
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="badge badge-info">
                                            {{ number_format((float) $entry->hours, 2, ',', ' ') }} h
                                        </span>
                                    </td>

                                    <td>
                                        {{ $entry->creator->name }}
                                    </td>

                                    {{-- Komentarze --}}
                                    <td style="min-width: 260px;">

                                        @forelse ($entry->comments as $comment)

                                            <div class="comment-box">

                                                <div class="comment-content">
                                                    {{ $comment->content }}
                                                </div>

                                                <small class="comment-meta">
                                                    <i class="fas fa-user-circle mr-1"></i>
                                                    {{ $comment->author->name }}

                                                    <span class="mx-1">•</span>

                                                    {{ $comment->created_at->format('d.m.Y H:i') }}
                                                </small>

                                            </div>

                                        @empty

                                            <p class="no-comments">
                                                <i class="far fa-comment-dots mr-1"></i>
                                                Brak komentarzy.
                                            </p>

                                        @endforelse

                                        {{-- Formularz komentarza --}}
                                        @if (
                                            auth()->user()->hasRole(['admin', 'supervisor'])
                                            || auth()->id() === $entry->user_id
                                        )

                                            <form
                                                action="{{ route('work-entry-comments.store', $entry) }}"
                                                method="POST"
                                                class="mt-2"
                                            >
                                                @csrf

                                                <textarea
                                                    name="content"
                                                    class="form-control mb-2 @error('content') is-invalid @enderror"
                                                    rows="2"
                                                    maxlength="2000"
                                                    placeholder="Dodaj komentarz..."
                                                    required
                                                >{{ old('content') }}</textarea>

                                                @error('content')
                                                    <div class="invalid-feedback d-block mb-2">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                <button type="submit"
                                                        class="btn btn-sm btn-primary">

                                                    <i class="fas fa-paper-plane mr-1"></i>
                                                    Dodaj komentarz

                                                </button>

                                            </form>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center py-5">

                                        <i class="fas fa-folder-open fa-3x mb-3 d-block"
                                           style="color: #6b7280;"></i>

                                        <strong>Brak zapisanych godzin pracy.</strong>

                                        <p class="text-muted mb-0 mt-1">
                                            W wybranym miesiącu nie ma jeszcze żadnych wpisów.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Paginacja --}}
                <div class="d-flex justify-content-center mt-3">
                    {{ $entries->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection