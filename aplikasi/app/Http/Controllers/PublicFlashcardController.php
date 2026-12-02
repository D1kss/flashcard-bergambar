<?php

namespace App\Http\Controllers;

use App\Models\Flashcard;
use Illuminate\Support\Facades\Storage;

class PublicFlashcardController extends Controller
{
    public function show(Flashcard $flashcard)
    {
        return view('public.show', FlashcardController::viewData($flashcard));
    }

    public function image(Flashcard $flashcard)
    {
        return $this->send($flashcard->image_path);
    }

    public function audio(Flashcard $flashcard)
    {
        return $this->send($flashcard->audio_path);
    }

    /*
     * response()->file() mendukung "Range request" yang dibutuhkan iPhone
     * untuk memutar audio, dan tidak memerlukan "php artisan storage:link".
     */
    private function send(?string $path)
    {
        abort_unless($path && Storage::disk('public')->exists($path), 404);

        $types = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
            'mp3' => 'audio/mpeg', 'wav' => 'audio/wav', 'webm' => 'audio/webm',
        ];

        return response()->file(Storage::disk('public')->path($path), [
            'Content-Type' => $types[pathinfo($path, PATHINFO_EXTENSION)] ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
