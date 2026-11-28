<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Przełożonego | Rejestracja Godzin Pracownika </title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (auth()->user()->hasRole(\App\Models\User::ROLE_SUPERVISOR))
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Dodaj Godziny Pracownika</h3></div>
                    <form action="{{ route('work_entry.create', auth()->user()) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="name">Nazwa użytkownika</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="text" id="name" name="name" value="{{ old('name')}}" required autofocus>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="name">Data</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="date" id="date" name="date" value="{{ old('date')}}" required autofocus>
                                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group">
                                <label for="name">Godziny</label>
                                <input class="form-control @error('name') is-invalid @enderror" type="numeric" id="hours" name="hours" value="{{ old('hours')}}" required autofocus>
                                @error('hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            </div>
                        </div>
                        <div class="card-footer"><button type="submit" class="btn btn-primary">Zarejestruj czas pracy</button></div>
                    </form>
                </div>
            @endif
    
</div>

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
</body>
<footer class="main-footer"><span>Edycja czasu pracownika</span></footer>
</html>
