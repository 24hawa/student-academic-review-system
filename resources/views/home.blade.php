{{-- Simple landing page after login. Replace/redirect it when the student and admin pages exist. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | SARS</title>
    <link rel="stylesheet" href="{{ asset('css/sars.css') }}">
</head>
<body style="font-family: Inter, system-ui, sans-serif; padding: 40px;">
    <h1>Student Academic Review System</h1>
    <p>You are logged in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }}).</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
