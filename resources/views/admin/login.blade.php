@extends('layouts.app')

@section('title', 'Admin Login | RaceDay Journal')
@section('meta_description', 'RaceDay Journal admin login.')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="container section">
    <h1>Admin Login</h1>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}" class="admin-form">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <label>
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="btn btn-primary" type="submit">Log in</button>
    </form>
</div>
@endsection
