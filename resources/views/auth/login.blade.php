@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<h1 class="h4 mb-3">Masuk</h1>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required>
    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-3" id="password" type="password" name="password" required>
    <label class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember">
        <span class="form-check-label">Ingat saya</span>
    </label>
    <button class="btn btn-primary w-100">Masuk</button>
</form>
<p class="mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
