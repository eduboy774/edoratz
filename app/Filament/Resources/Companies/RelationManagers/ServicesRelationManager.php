<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Support\Translated;
use App\Models\Service;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

/** AD-03 */
class ServicesRelationManager extends OrderedRelationManager
{
    protected static string $relationship = 'services';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $required) => [
                TextInput::make("title.{$locale}")->label('Title')->required($required)->maxLength(100),
                Textarea::make("description.{$locale}")->label('Description')->maxLength(300)->rows(3),
            ]),
            Toggle::make('is_active')->label('Show on the website')->default(true),
        ]);
    }

    protected function columns(): array
    {
        return [
            TextColumn::make('title')->description(fn (Service $record) => $record->description)->wrap(),
            ToggleColumn::make('is_active')->label('Shown'),
        ];
    }
}
