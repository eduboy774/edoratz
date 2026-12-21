<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/** Details a super admin can change on the Settings screen (AD-09, FR-19). */
class SiteSettings extends Settings
{
    /** Digits only with the country code, as wa.me expects. */
    public string $whatsapp;

    // Plain comments on the arrays: the package reads @var types and fails on arrays of strings.
    // A list, written the way visitors read them, for example 0766 577 780.
    public array $phones;

    public ?string $email;

    public string $address;

    public ?string $map_url;

    public ?string $tiktok;

    public ?string $instagram;

    public ?string $facebook;

    // By language (en, sw). Empty means the text in lang/.
    public array $footer_text;

    // By language. Used by pages without their own description.
    public array $seo_description;

    public ?string $analytics_id;

    public static function group(): string
    {
        return 'site';
    }

    /** @return array<string, string> */
    public function socialLinks(): array
    {
        return array_filter(['TikTok' => $this->tiktok, 'Instagram' => $this->instagram, 'Facebook' => $this->facebook]);
    }

    /** The footer or description text in the visitor's language. */
    public function text(string $key): string
    {
        return ($this->{$key}[app()->getLocale()] ?? null) ?: __('site.description');
    }
}
