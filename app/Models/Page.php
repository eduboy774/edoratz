<?php

namespace App\Models;

use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

/** Editable text for the about, privacy and home pages, found by key. */
#[Fillable(['key', 'title', 'body', 'meta_title', 'meta_description'])]
class Page extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsStaffChanges;

    public array $translatable = ['title', 'body', 'meta_title', 'meta_description'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('share')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('web')->fit(Fit::Max, 1200, 1200)->format('webp')->nonQueued();
        $this->addMediaConversion('thumb')->fit(Fit::Crop, 600, 450)->format('webp')->nonQueued();
        // JPG, because not every chat app shows WebP in link previews
        $this->addMediaConversion('share')->fit(Fit::Crop, 1200, 630)->format('jpg')->performOnCollections('share')->nonQueued();
    }

    /** The page keys are also the route names. */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => route($this->key === 'companies' ? 'companies.index' : $this->key));
    }

    /** The companies list and the contact page are built from other data and have no text of their own. */
    public function hasOwnText(): bool
    {
        return ! in_array($this->key, ['companies', 'contact'], true);
    }

    /** "About" for the page with the key "about". */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => Str::headline($this->key));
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
