@extends('layouts.app')
@section('title', $flashcard->exists ? 'Edit Flashcard' : 'Create Flashcard')
@section('content')
<main class="page narrow">
    <p><a href="{{ route('admin.dashboard') }}">&larr; Dashboard</a></p>
    <h1 class="ribbon">{{ $flashcard->exists ? 'Edit Flashcard' : 'Create Flashcard' }}</h1>

    @if (session('status')) <p class="notice">{{ session('status') }}</p> @endif
    @if ($errors->any())
        <ul class="card error">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    @endif

    <form id="flashcard-form" method="POST" enctype="multipart/form-data"
          action="{{ $flashcard->exists ? route('admin.update', $flashcard) : route('admin.store') }}">
        @csrf
        @if ($flashcard->exists) @method('PUT') @endif

        <section class="card">
            <h2>1. Gambar</h2>
            <img id="image-preview" class="preview" alt="Preview gambar"
                 @if ($flashcard->exists) src="{{ $flashcard->imageUrl() }}" @else hidden @endif>
            <label for="image">{{ $flashcard->exists ? 'Ganti gambar' : 'Pilih gambar' }} (JPG, PNG, WEBP, maks. 5 MB)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                   @if (! $flashcard->exists) required @endif>
        </section>

        <section class="card">
            <h2>2. Kosakata</h2>
            @php
                $fields = [
                'title_en' => ['Judul bahasa Inggris', 'Classroom', true],
                'title_id' => ['Terjemahan Indonesia', 'Ruang kelas', true],
                'chapter' => ['Kategori / Chapter', 'Places in School', true],
                'sentence_en' => ['Kalimat contoh (Inggris)', "Let's go into the classroom.", false],
                'sentence_id' => ['Terjemahan kalimat', 'Ayo masuk ke ruang kelas.', false],
                'pronunciation' => ['Cara baca (boleh kosong)', 'Lets gou in-tu dhe klas-rum.', false],
                ];
            @endphp
            @foreach ($fields as $name => [$label, $example, $required])
                <label for="{{ $name }}">{{ $label }}</label>
                <input type="text" id="{{ $name }}" name="{{ $name }}" placeholder="{{ $example }}"
                       maxlength="{{ $required ? 100 : 255 }}"
                       value="{{ old($name, $flashcard->$name) }}" @if ($required) required @endif>
            @endforeach
        </section>

        <section class="card" id="recorder"
                 data-save-url="{{ $flashcard->exists ? route('admin.audio', $flashcard) : '' }}">
            <h2>3. Suara</h2>
            <p class="hint">Rekam maksimal 30 detik, atau unggah file MP3 / WAV / WEBM.</p>
            <div class="actions">
                <button type="button" class="btn danger" id="btn-record">Record</button>
                <button type="button" class="btn" id="btn-stop" disabled>Stop Recording</button>
                <button type="button" class="btn" id="btn-play" @if (! $flashcard->audio_path) disabled @endif>Play</button>
                <button type="button" class="btn" id="btn-again" disabled>Record Again</button>
                <button type="button" class="btn yellow" id="btn-save" disabled>Save Audio</button>
            </div>
            <p id="record-status" class="notice" role="status">
                {{ $flashcard->audio_path ? 'Sudah ada suara tersimpan.' : 'Belum ada suara.' }}
            </p>
            <audio id="audio-preview" preload="auto"
                   @if ($flashcard->audio_path) src="{{ $flashcard->audioUrl() }}" @endif></audio>
            <label for="audio">Atau unggah file audio</label>
            <input type="file" id="audio" name="audio" accept=".mp3,.wav,.webm">
            @unless ($flashcard->exists)
                <p class="hint">Pada kartu baru, "Save Audio" sekaligus menyimpan seluruh flashcard.</p>
            @endunless
        </section>

        <button class="btn primary big" type="submit">Save Flashcard</button>
    </form>
</main>
@endsection
@push('scripts')
<script src="/js/admin.js"></script>
@endpush
