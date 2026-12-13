<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | RaceDay Journal</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-shell">
    <div class="login-card">
        <div class="login-brand">
            <span class="admin-brand-mark">RJ</span>
            <h1>RaceDay <strong>Journal</strong></h1>
            <p>Admin Panel — sign in to manage the schedule</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <ul style="margin:0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       autocomplete="email" autofocus placeholder="you@example.com"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required
                       autocomplete="current-password" placeholder="Your admin password">
            </div>
            <div class="check-row">
                <input type="checkbox" id="remember" name="remember" value="1">
                <label for="remember"><strong>Remember me</strong>
                    <span class="help">Stay signed in on this device.</span>
                </label>
            </div>
            <button class="btn btn-primary" type="submit">Log in</button>
        </form>

        <p class="login-foot"><a href="{{ route('home') }}">← Back to RaceDay Journal</a></p>
    </div>
</div>
</body>
</html>
