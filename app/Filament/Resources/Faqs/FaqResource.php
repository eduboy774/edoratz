<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Support\Translated;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** Questions about the whole group, on the Contact page. A company's own questions are on its edit screen. */
class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static ?string $modelLabel = 'group question';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-circle-question-mark';

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNull('company_id');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $required) => [
                TextInput::make("question.{$locale}")->label('Question')->required($required)->maxLength(200),
                Textarea::make("answer.{$locale}")->label('Answer')->required($required)->maxLength(1000)->rows(4),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([self::questionColumn()])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function questionColumn(): TextColumn
    {
        return TextColumn::make('question')->description(fn (Faq $record) => $record->answer)->wrap();
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageFaqs::route('/')];
    }
}
