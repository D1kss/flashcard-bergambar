<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Flashcard extends Model
{
    protected $fillable = [
        'slug', 'title_en', 'title_id', 'chapter',
        'sentence_en', 'sentence_id', 'pronunciation',
        'image_path', 'audio_path',
    ];

    // URL memakai slug: /flashcard/classroom
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Slug dibuat sekali saja, agar QR yang sudah dicetak tidak rusak.
    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'kartu';
        $slug = $base;

        for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    // Alamat yang ditanam di QR Code.
    public function publicUrl(): string
    {
        return rtrim(config('flashcard.public_url'), '/').'/flashcard/'.$this->slug;
    }

    public function imageUrl(): string
    {
        return route('media.image', $this, false).'?v='.md5($this->image_path);
    }

    public function audioUrl(): ?string
    {
        return $this->audio_path
            ? route('media.audio', $this, false).'?v='.md5($this->audio_path)
            : null;
    }
}
