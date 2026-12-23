@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="h4">Halo, {{ auth()->user()->name }}</h1>
<p>Akun kamu sudah aktif. Chatbot kesehatan akan tersedia di halaman ini.</p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn btn-primary">Keluar</button>
</form>
@endsection
