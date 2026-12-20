<?php

namespace App\Models;

use App\Models\Concerns\LogsStaffChanges;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'name', 'slug', 'tagline', 'short_description', 'description', 'icon', 'accent_color', 'cta_label',
    'whatsapp_number', 'is_active', 'is_coming_soon', 'sort_order', 'meta_title', 'meta_description',
])]
class Company extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia, LogsStaffChanges;

    public array $translatable = [
        'tagline', 'short_description', 'description', 'cta_label', 'meta_title', 'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_coming_soon' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero')->singleFile();
        $this->addMediaCollection('share')->singleFile();
        $this->addMediaCollection('photos');
    }

    /** Uploads are shown as resized WebP copies, so pages stay light on mobile data (NF-01). */
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('web')->fit(Fit::Max, 1200, 1200)->format('webp')->nonQueued();
        $this->addMediaConversion('thumb')->fit(Fit::Crop, 600, 450)->format('webp')->nonQueued();
        // JPG, because not every chat app shows WebP in link previews
        $this->addMediaConversion('share')->fit(Fit::Crop, 1200, 630)->format('jpg')->performOnCollections('share', 'hero')->nonQueued();
    }

    /** Companies visitors can see, in the order set by the admin. */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('sort_order')->orderBy('id');
    }

    public function points(): HasMany
    {
        return $this->hasMany(CompanyPoint::class)->orderBy('sort_order')->orderBy('id');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order')->orderBy('id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function managers(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /** Edora Academy has its own page instead of the shared company page. */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => $this->slug === 'academy'
            ? route('academy')
            : route('companies.show', $this->slug));
    }

    /** "Tonics" for "Edora Tonics". */
    protected function shortName(): Attribute
    {
        return Attribute::get(fn () => Str::after($this->name, 'Edora '));
    }
}
