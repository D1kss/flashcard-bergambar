@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<main class="page">
    <h1 class="ribbon">Kartu Flashcard Saya</h1>

    @if (session('status')) <p class="notice">{{ session('status') }}</p> @endif

    <div class="actions">
        <a class="btn primary" href="{{ route('admin.create') }}">+ Buat Flashcard</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn" type="submit">Keluar</button>
        </form>
    </div>

    <div class="grid">
        @forelse ($flashcards as $item)
            <article class="card center">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title_en }}">
                <h2>{{ $item->title_en }}</h2>
                <p>{{ $item->title_id }} &middot; {{ $item->chapter }}</p>
                <p class="hint">{{ $item->audio_path ? 'Suara sudah ada' : 'Belum ada suara' }}</p>
                <div class="actions">
                    <a class="btn" href="{{ route('admin.edit', $item) }}">Edit</a>
                    <a class="btn" href="{{ route('admin.preview', $item) }}">Preview</a>
                    <a class="btn yellow" href="{{ route('admin.qr', $item) }}">QR Code</a>
                    <form method="POST" action="{{ route('admin.destroy', $item) }}"
                          onsubmit="return confirm('Hapus flashcard ini? QR yang sudah dicetak tidak akan berfungsi.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn danger" type="submit">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="card">Belum ada flashcard.</p>
        @endforelse
    </div>
</main>
@endsection
