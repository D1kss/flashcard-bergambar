<?php

namespace Tests\Feature;

use App\Models\Flashcard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlashcardTest extends TestCase
{
    use RefreshDatabase;

    private function wav(): UploadedFile
    {
        $data = str_repeat("\0", 1600);
        $header = 'RIFF'.pack('V', 36 + strlen($data)).'WAVEfmt '
            .pack('VvvVVvv', 16, 1, 1, 8000, 16000, 2, 16).'data'.pack('V', strlen($data));

        return UploadedFile::fake()->createWithContent('rekaman.wav', $header.$data);
    }

    private function createCard(): Flashcard
    {
        $this->withSession(['is_admin' => true])->post('/admin/flashcards', [
            'title_en' => 'Classroom',
            'title_id' => 'Ruang kelas',
            'chapter' => 'Places in School',
            'image' => UploadedFile::fake()->image('kelas.png'),
        ])->assertSessionHasNoErrors();

        return Flashcard::latest('id')->first();
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['flashcard.public_url' => 'https://contoh.test']);
    }

    public function test_admin_wajib_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_simpan_flashcard_dan_halaman_publik(): void
    {
        $card = $this->createCard();

        $this->assertSame('classroom', $card->slug);
        $this->assertSame('https://contoh.test/flashcard/classroom', $card->publicUrl());
        Storage::disk('public')->assertExists($card->image_path);

        $this->flushSession();
        $this->get('/flashcard/classroom')->assertOk()->assertSee('Ruang kelas');
    }

    public function test_slug_selalu_unik(): void
    {
        $this->createCard();
        $this->assertSame('classroom-2', $this->createCard()->slug);
    }

    public function test_simpan_audio(): void
    {
        $card = $this->createCard();

        $this->withSession(['is_admin' => true])->post("/admin/flashcards/{$card->slug}/audio", ['audio' => $this->wav()], ['Accept' => 'application/json'])
            ->assertOk();

        Storage::disk('public')->assertExists($card->refresh()->audio_path);
        $this->get("/media/{$card->slug}/audio")->assertOk()->assertHeader('Content-Type', 'audio/wav');
    }

    public function test_file_bukan_audio_ditolak(): void
    {
        $card = $this->createCard();

        // File asli (bukan fake) agar isi file benar-benar diperiksa.
        $path = tempnam(sys_get_temp_dir(), 'palsu');
        file_put_contents($path, 'bukan audio');

        $this->withSession(['is_admin' => true])->post("/admin/flashcards/{$card->slug}/audio",
            ['audio' => new UploadedFile($path, 'palsu.mp3', null, null, true)],
            ['Accept' => 'application/json'])
            ->assertStatus(422);
    }

    public function test_qr_png_dan_svg(): void
    {
        $card = $this->createCard();

        $this->withSession(['is_admin' => true])->get("/admin/flashcards/{$card->slug}/qr")->assertOk();
        $this->get("/admin/flashcards/{$card->slug}/qr.png")->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get("/admin/flashcards/{$card->slug}/qr.svg")->assertOk()->assertHeader('Content-Type', 'image/svg+xml');
    }
}
