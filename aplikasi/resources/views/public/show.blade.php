@extends('layouts.app')
@section('title', $flashcard->title_en.' - '.$flashcard->title_id)
@section('content')
<main class="page learn">
    @if ($preview)
        <p class="notice">Mode Preview &middot; <a href="{{ route('admin.edit', $flashcard) }}">Kembali ke Edit</a></p>
    @endif

    <article class="card lesson">
        <p class="ribbon">{{ $flashcard->chapter }}</p>

        <div class="lesson-picture">
            <img src="{{ $flashcard->imageUrl() }}" alt="Ilustrasi {{ $flashcard->title_en }}">
        </div>

        <div class="lesson-text">
            <h1 lang="en">{{ $flashcard->title_en }}</h1>
            <p class="translation">{{ $flashcard->title_id }}</p>

            @if ($flashcard->sentence_en)
                <p class="sentence en" lang="en"><span class="tag">EN</span> {{ $flashcard->sentence_en }}</p>
            @endif
            @if ($flashcard->sentence_id)
                <p class="sentence id"><span class="tag">ID</span> {{ $flashcard->sentence_id }}</p>
            @endif

            <div class="helper">
                @if ($flashcard->pronunciation)
                    <p class="pronunciation"><strong>Pronunciation</strong>{{ $flashcard->pronunciation }}</p>
                @endif
                <img src="/images/anak.jpg" alt="">
            </div>

            @if ($flashcard->audio_path)
                <audio id="player" src="{{ $flashcard->audioUrl() }}" preload="auto"></audio>
                <div class="actions">
                    <button type="button" class="btn primary big" id="play">&#9654; Play Audio</button>
                    <button type="button" class="btn yellow big" id="replay">&#8635; Replay</button>
                </div>
                <p id="player-status" class="hint" role="status"></p>
            @else
                <p class="notice">Suara belum tersedia.</p>
            @endif
        </div>
    </article>

    <nav class="actions pager">
        @php($routeName = $preview ? 'admin.preview' : 'flashcard.show')
        @if ($previous)
            <a class="btn" href="{{ route($routeName, $previous) }}">&larr; Previous</a>
        @else
            <span class="btn disabled" aria-disabled="true">&larr; Previous</span>
        @endif
        @if ($next)
            <a class="btn" href="{{ route($routeName, $next) }}">Next &rarr;</a>
        @else
            <span class="btn disabled" aria-disabled="true">Next &rarr;</span>
        @endif
    </nav>
</main>
@endsection
@push('scripts')
<script src="/js/player.js"></script>
@endpush
