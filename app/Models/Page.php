<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

/** Editable text for the about, privacy and home pages, found by key. */
#[Fillable(['key', 'title', 'body', 'meta_title', 'meta_description'])]
class Page extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    public array $translatable = ['title', 'body', 'meta_title', 'meta_description'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('share')->singleFile();
    }
}
