<?php

namespace App\Filament\Resources\Programs;

use App\Enums\ProgramMode;
use App\Filament\Support\Translated;
use App\Models\AcademyProgram;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/** AD-06 */
class ProgramResource extends Resource
{
    protected static ?string $model = AcademyProgram::class;

    protected static ?string $modelLabel = 'program';

    protected static string|UnitEnum|null $navigationGroup = 'Academy';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-graduation-cap';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Translated::tabs(fn (string $locale, bool $required) => [
                TextInput::make("title.{$locale}")->label('Title')->required($required)->maxLength(100),
                Textarea::make("description.{$locale}")->label('Description')->maxLength(600)->rows(3),
            ]),
            TextInput::make('track')->maxLength(50)->placeholder('For example Tech, Sales or Services'),
            TextInput::make('duration')->maxLength(50)->placeholder('For example 3 months'),
            Select::make('mode')->label('How people learn')->options(ProgramMode::class)->required(),
            DatePicker::make('intake_date')->helperText('Shown as [TBC] when empty.'),
            Toggle::make('is_open')->label('Open for applications')
                ->helperText('People can apply only while this is on.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->wrap(),
                TextColumn::make('mode')->label('How people learn'),
                TextColumn::make('intake_date')->date('j M Y')->placeholder('[TBC]')->sortable(),
                TextColumn::make('applications_count')->counts('applications')->label('Applications'),
                ToggleColumn::make('is_open')->label('Open'),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManagePrograms::route('/')];
    }
}
