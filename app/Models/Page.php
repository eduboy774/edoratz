<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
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

    /** The title with *starred words* in the amber highlight colour. Everything else is escaped. */
    protected function highlightedTitle(): Attribute
    {
        return Attribute::get(fn () => new HtmlString(
            preg_replace('/\*(.+?)\*/u', '<span class="text-amber">$1</span>', e($this->title)),
        ));
    }

    /** The body written in the admin editor, with scripts and unsafe attributes removed. */
    protected function safeBody(): Attribute
    {
        return Attribute::get(fn () => new HtmlString(Str::sanitizeHtml($this->body ?? '')));
    }
}
