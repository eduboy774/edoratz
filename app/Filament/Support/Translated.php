<?php

namespace App\Filament\Support;

use Closure;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

/**
 * One tab per language. Filament has no translation plugin after version 3, so each field is named
 * "title.en" and "title.sw", which is how the models already store it. Only English is required;
 * visitors see English where Kiswahili is empty.
 */
class Translated
{
    /** @param  Closure(string $locale, bool $required): array  $fields */
    public static function tabs(Closure $fields): Tabs
    {
        return Tabs::make('Language')
            ->tabs(array_map(
                fn (string $locale, string $label) => Tab::make($label)->schema($fields($locale, $locale === 'en')),
                array_keys(config('edora.locales')),
                config('edora.locales'),
            ))
            ->columnSpanFull();
    }
}
