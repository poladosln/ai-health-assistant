@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<h1 class="h4 mb-3">Buat akun</h1>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <label class="form-label" for="name">Nama</label>
    <input class="form-control mb-3" id="name" name="name" value="{{ old('name') }}" required>
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" required>
    <label class="form-label" for="password">Password (minimal 8 karakter)</label>
    <input class="form-control mb-3" id="password" type="password" name="password" required>
    <label class="form-label" for="password_confirmation">Ulangi password</label>
    <input class="form-control mb-3" id="password_confirmation" type="password" name="password_confirmation" required>
    <button class="btn btn-primary w-100">Daftar</button>
</form>
<p class="mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
