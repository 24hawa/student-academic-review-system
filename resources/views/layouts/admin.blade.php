<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administrator | Student Academic Review System')</title>

    <link rel="stylesheet" href="{{ asset('css/sars.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sars-admin.css') }}">
</head>
<body>
    <header class="app-header">
        <div class="app-header__brand">SARS <span>Administrator</span></div>
        <nav class="app-header__nav">
            <a href="{{ route('admin.requests.index') }}">Review requests</a>
            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="app-header__logout">Logout</button>
                </form>
            @endif
        </nav>
    </header>

    <main class="app-main">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
