@extends('layouts.app')

@section('content')

<style>
    .work-entry-page {
        color: #e5e7eb;
    }

    .work-entry-page .form-card {
        background-color: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .work-entry-page .form-card-header {
        background: linear-gradient(135deg, #263244, #1e3a5f);
        border-bottom: 1px solid #374151;
        padding: 22px 26px;
    }

    .work-entry-page .form-card-header h4 {
        color: #f9fafb;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .work-entry-page .form-card-header p {
        color: #cbd5e1;
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .work-entry-page .form-card-body {
        padding: 28px;
    }

    .work-entry-page .form-label {
        color: #e5e7eb;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .work-entry-page .form-control,
    .work-entry-page .form-select {
        background-color: #111827;
        border: 1px solid #4b5563;
        color: #f3f4f6;
        border-radius: 7px;
        min-height: 43px;
    }

    .work-entry-page .form-control::placeholder {
        color: #9ca3af;
    }

    .work-entry-page .form-control:focus,
    .work-entry-page .form-select:focus {
        background-color: #111827;
        border-color: #3b82f6;
        color: #fff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    .work-entry-page input[type="date"] {
        color-scheme: dark;
    }

    .work-entry-page .form-select option {
        background-color: #1f2937;
        color: #f3f4f6;
    }

    .work-entry-page .form-group {
        margin-bottom: 24px;
    }

    .work-entry-page .form-hint {
        color: #9ca3af;
        font-size: 0.82rem;
        margin-top: 7px;
    }

    .work-entry-page .form-control.is-invalid,
    .work-entry-page .form-select.is-invalid {
        border-color: #ef4444;
    }

    .work-entry-page .invalid-feedback {
        color: #fca5a5;
    }

    .work-entry-page .btn-primary {
        background-color: #2563eb;
        border-color: #2563eb;
        border-radius: 7px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .work-entry-page .btn-primary:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
    }

    .work-entry-page .btn-secondary {
        background-color: #4b5563;
        border-color: #4b5563;
        color: #fff;
        border-radius: 7px;
        padding: 10px 20px;
    }

    .work-entry-page .btn-secondary:hover {
        background-color: #374151;
        border-color: #374151;
    }

    .work-entry-page .alert-success {
        background-color: #123b2c;
        border: 1px solid #166534;
        color: #bbf7d0;
    }

    .work-entry-page .form-footer {
        border-top: 1px solid #374151;
        padding-top: 22px;
        display: flex;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 576px) {
        .work-entry-page .form-card-body {
            padding: 20px;
        }

        .work-entry-page .form-card-header {
            padding: 20px;
        }

        .work-entry-page .form-footer {
            flex-direction: column-reverse;
        }

        .work-entry-page .form-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="work-entry-page">
    <div class="container py-4">

        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <div class="form-card">

                    {{-- Nagłówek --}}
                    <div class="form-card-header">
                        <h4>Dodawanie godzin pracy</h4>
                        <p>
                            Wprowadź pracownika, datę oraz liczbę przepracowanych godzin.
                        </p>
                    </div>

                    <div class="form-card-body">

                        {{-- Komunikat o powodzeniu --}}
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form
                            method="POST"
                            action="{{ route('work-entries.store') }}"
                        >
                            @csrf

                            {{-- Pracownik --}}
                            <div class="form-group">

                                <label for="user_id" class="form-label">
                                    Pracownik
                                </label>

                                <select
                                    name="user_id"
                                    id="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">
                                        Wybierz pracownika
                                    </option>

                                    @foreach ($employees as $employee)
                                        <option
                                            value="{{ $employee->id }}"
                                            @selected(old('user_id') == $employee->id)
                                        >
                                            {{ $employee->name }} ({{ $employee->email }})
                                        </option>
                                    @endforeach

                                </select>

                                @error('user_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Data pracy --}}
                            <div class="form-group">

                                <label for="work_date" class="form-label">
                                    Data pracy
                                </label>

                                <input
                                    type="date"
                                    name="work_date"
                                    id="work_date"
                                    class="form-control @error('work_date') is-invalid @enderror"
                                    value="{{ old('work_date', now()->format('Y-m-d')) }}"
                                    required
                                >

                                @error('work_date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-hint">
                                    Wybierz dzień, którego dotyczy wpis.
                                </div>

                            </div>

                            {{-- Liczba godzin --}}
                            <div class="form-group">

                                <label for="hours" class="form-label">
                                    Liczba przepracowanych godzin
                                </label>

                                <input
                                    type="number"
                                    name="hours"
                                    id="hours"
                                    class="form-control @error('hours') is-invalid @enderror"
                                    min="0.01"
                                    max="24"
                                    step="0.01"
                                    value="{{ old('hours') }}"
                                    placeholder="Np. 8.00"
                                    required
                                >

                                @error('hours')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-hint">
                                    Dozwolony zakres: od 0,01 do 24 godzin.
                                </div>

                            </div>

                            {{-- Przyciski --}}
                            <div class="form-footer">

                                <a
                                    href="{{ route('work-entries.index') }}"
                                    class="btn btn-secondary"
                                >
                                    Wróć do historii
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Zapisz godziny
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection