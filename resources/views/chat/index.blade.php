@extends('layouts.app')
@section('title', 'Chat')
@section('width', '720px')
@section('content')
<p class="small text-secondary">Informasi umum, bukan diagnosis atau pengganti dokter.</p>
<div class="d-flex justify-content-between mb-2">
    <a href="{{ route('dashboard') }}">Percakapan baru</a>
    <span>Sisa kuota: {{ $remaining }}</span>
</div>
@if ($history->isNotEmpty())
<details class="mb-3">
    <summary>Riwayat chat</summary>
    @foreach ($history as $item)
        <a class="d-block" href="{{ route('chat.show', $item) }}">{{ $item->title }}</a>
    @endforeach
</details>
@endif
@foreach ($messages as $message)
    <div class="p-3 mb-2 rounded {{ $message->sender === 'user' ? 'bg-primary-subtle ms-5' : ($message->is_emergency ? 'alert-danger border border-danger me-5' : 'bg-light me-5') }}" style="white-space: pre-wrap">{{ $message->content }}</div>
@endforeach
<form method="POST" action="{{ $conversation ? route('chat.reply', $conversation) : route('chat.store') }}" class="mt-3">
    @csrf
    <label class="form-label" for="message">Pertanyaanmu</label>
    <textarea class="form-control mb-2" id="message" name="message" rows="3" maxlength="1000" required>{{ old('message') }}</textarea>
    <button class="btn btn-primary">Kirim</button>
</form>
<form method="POST" action="{{ route('logout') }}" class="mt-3">
    @csrf
    <button class="btn btn-link p-0">Keluar</button>
</form>
@endsection
