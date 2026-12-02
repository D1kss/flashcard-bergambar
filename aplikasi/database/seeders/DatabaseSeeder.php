<?php

namespace Database\Seeders;

use App\Models\Flashcard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tidak menimpa data yang sudah Anda ubah.
        if (Flashcard::where('slug', 'classroom')->exists()) {
            return;
        }

        $path = 'flashcards/images/classroom.jpg';
        Storage::disk('public')->put($path, file_get_contents(public_path('images/classroom.jpg')));

        Flashcard::create([
            'slug' => 'classroom',
            'title_en' => 'Classroom',
            'title_id' => 'Ruang kelas',
            'chapter' => 'Places in School',
            'sentence_en' => "Let's go into the classroom.",
            'sentence_id' => 'Ayo masuk ke ruang kelas.',
            'pronunciation' => 'Lets gou in-tu dhe klas-rum.',
            'image_path' => $path,
        ]);
    }
}
