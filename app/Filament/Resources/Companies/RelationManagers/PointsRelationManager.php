<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Filament\Support\Translated;
use App\Models\CompanyPoint;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class PointsRelationManager extends OrderedRelationManager
{
    protected static string $relationship = 'points';

    protected static ?string $title = 'Why choose us';

    protected static ?string $modelLabel = 'reason';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $required) => [
                TextInput::make("title.{$locale}")->label('Title')->required($required)->maxLength(100),
                Textarea::make("text.{$locale}")->label('Text')->maxLength(300)->rows(3),
            ]),
        ]);
    }

    protected function columns(): array
    {
        return [TextColumn::make('title')->description(fn (CompanyPoint $record) => $record->text)->wrap()];
    }
}
