<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FlashcardController extends Controller
{
    private const AUDIO_RULES = [
        'file',
        'max:10240',
        'extensions:mp3,wav,webm',
        // File WEBM sering terbaca sebagai video/webm oleh PHP.
        'mimetypes:audio/mpeg,audio/mp3,audio/wav,audio/x-wav,audio/wave,audio/webm,video/webm',
    ];

    public function index()
    {
        return view('admin.dashboard', ['flashcards' => Flashcard::orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.form', ['flashcard' => new Flashcard]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['slug'] = Flashcard::uniqueSlug($data['title_en']);
        $data['image_path'] = $this->storeFile($request->file('image'), 'images');

        if ($request->hasFile('audio')) {
            $data['audio_path'] = $this->storeFile($request->file('audio'), 'audio');
        }

        unset($data['image'], $data['audio']);
        $flashcard = Flashcard::create($data);

        return redirect()->route('admin.qr', $flashcard)
            ->with('status', 'Flashcard tersimpan. QR Code sudah dibuat.');
    }

    public function edit(Flashcard $flashcard)
    {
        return view('admin.form', compact('flashcard'));
    }

    public function update(Request $request, Flashcard $flashcard)
    {
        $data = $this->validated($request, false);
        unset($data['image'], $data['audio']);
        $old = [];

        foreach (['image' => 'images', 'audio' => 'audio'] as $field => $folder) {
            if ($request->hasFile($field)) {
                $old[] = $flashcard->{$field.'_path'};
                $data[$field.'_path'] = $this->storeFile($request->file($field), $folder);
            }
        }

        $flashcard->update($data);
        Storage::disk('public')->delete(array_filter($old));

        return redirect()->route('admin.edit', $flashcard)->with('status', 'Perubahan tersimpan.');
    }

    // Tombol "Save Audio" pada halaman Edit.
    public function saveAudio(Request $request, Flashcard $flashcard)
    {
        $request->validate(['audio' => ['required', ...self::AUDIO_RULES]], $this->messages());

        $old = $flashcard->audio_path;
        $flashcard->update(['audio_path' => $this->storeFile($request->file('audio'), 'audio')]);

        if ($old) {
            Storage::disk('public')->delete($old);
        }

        return response()->json([
            'message' => 'Rekaman tersimpan di server.',
            'url' => $flashcard->audioUrl(),
        ]);
    }

    public function destroy(Flashcard $flashcard)
    {
        Storage::disk('public')->delete(array_filter([$flashcard->image_path, $flashcard->audio_path]));
        $flashcard->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Flashcard dihapus.');
    }

    public function preview(Flashcard $flashcard)
    {
        return view('public.show', $this->viewData($flashcard) + ['preview' => true]);
    }

    // Data halaman belajar, termasuk kartu sebelum dan sesudahnya.
    public static function viewData(Flashcard $flashcard): array
    {
        return [
            'flashcard' => $flashcard,
            'previous' => Flashcard::where('id', '<', $flashcard->id)->orderByDesc('id')->first(),
            'next' => Flashcard::where('id', '>', $flashcard->id)->orderBy('id')->first(),
            'preview' => false,
        ];
    }

    private function validated(Request $request, bool $creating): array
    {
        return $request->validate([
            'title_en' => 'required|string|max:100',
            'title_id' => 'required|string|max:100',
            'chapter' => 'required|string|max:100',
            'sentence_en' => 'nullable|string|max:255',
            'sentence_id' => 'nullable|string|max:255',
            'pronunciation' => 'nullable|string|max:255',
            'image' => [$creating ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'audio' => ['nullable', ...self::AUDIO_RULES],
        ], $this->messages());
    }

    private function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'audio.extensions' => 'Audio harus berformat MP3, WAV, atau WEBM.',
            'audio.mimetypes' => 'Isi file bukan audio MP3, WAV, atau WEBM.',
            'audio.max' => 'Ukuran audio maksimal 10 MB.',
            'uploaded' => 'File :attribute gagal diunggah. Periksa upload_max_filesize di php.ini.',
        ];
    }

    private function storeFile(UploadedFile $file, string $folder): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return $file->storeAs("flashcards/$folder", Str::uuid().'.'.$extension, 'public');
    }
}
