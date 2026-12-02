@extends('layouts.app')
@section('title', 'QR Code '.$flashcard->title_en)
@section('content')
<main class="page narrow">
    <div class="no-print">
        <p><a href="{{ route('admin.dashboard') }}">&larr; Dashboard</a></p>
        <h1 class="ribbon">QR Code Generator</h1>
        @if (session('status')) <p class="notice">{{ session('status') }}</p> @endif
        @if ($isLocal)
            <p class="card error"><strong>Jangan cetak dulu.</strong> QR ini berisi alamat localhost, sehingga
            tidak bisa dibuka dari HP. Isi FLASHCARD_PUBLIC_URL di file .env (lihat README).</p>
        @endif

        <section class="card center">
            <img class="qr" id="qr" src="{{ route('admin.qr.image', [$flashcard, 'png'], false) }}" alt="QR Code">
            <p class="url"><a href="{{ $url }}" target="_blank" rel="noopener">{{ $url }}</a></p>
            <div class="actions">
                <a class="btn primary" href="{{ route('admin.qr.image', [$flashcard, 'png']) }}?download=1">Unduh PNG</a>
                <a class="btn primary" href="{{ route('admin.qr.image', [$flashcard, 'svg']) }}?download=1">Unduh SVG</a>
            </div>
        </section>
    </div>

    {{-- Desain kartu referensi hanya dibuat untuk Classroom. --}}
    @if ($flashcard->slug === 'classroom')
        <section class="card center sheet">
            <h2 class="no-print">Kartu fisik (8 &times; 12 cm)</h2>
            <div class="actions no-print">
                <button type="button" class="btn yellow" onclick="window.print()">Cetak kartu</button>
                <button type="button" class="btn" id="btn-card">Unduh sisi belakang (PNG)</button>
            </div>
            <div class="print-cards">
                <img class="print-card" src="/images/kartu-depan.jpg" alt="Sisi depan">
                <div class="print-card back">
                    <img id="card-back" src="/images/kartu-belakang.jpg" alt="Sisi belakang">
                    <img class="back-qr" src="{{ route('admin.qr.image', [$flashcard, 'png'], false) }}" alt="QR Code">
                </div>
            </div>
            <p class="hint no-print">Teks pada desain kartu ini tetap seperti gambar referensi, walaupun data diubah.</p>
        </section>
    @endif
</main>
@endsection
@push('scripts')
<script>
// Menggabungkan desain belakang dan QR menjadi satu file PNG.
document.getElementById('btn-card')?.addEventListener('click', async () => {
    const back = document.getElementById('card-back');
    const qr = document.querySelector('.back-qr');
    await Promise.all([back.decode(), qr.decode()]);

    const canvas = document.createElement('canvas');
    canvas.width = back.naturalWidth;
    canvas.height = back.naturalHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(back, 0, 0);
    ctx.drawImage(qr, 188, 978, 244, 244); // posisi kotak putus-putus

    const link = document.createElement('a');
    link.href = canvas.toDataURL('image/png');
    link.download = 'kartu-belakang-classroom.png';
    link.click();
});
</script>
@endpush
