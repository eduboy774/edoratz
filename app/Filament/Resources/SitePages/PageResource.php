<?php

namespace App\Filament\Resources\SitePages;

use App\Filament\Resources\Companies\RelationManagers\PhotosRelationManager;
use App\Filament\Support\Translated;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** AD-04: the Home top text, About and Privacy. FR-20: search engine text and share image of every page. */
class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $slug = 'pages';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-file-text';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Text')->columnSpanFull()->visible(fn (Page $record) => $record->hasOwnText())->schema([
                Translated::tabs(fn (string $locale, bool $required) => [
                    TextInput::make("title.{$locale}")->label('Title')->required($required)->maxLength(150)
                        ->helperText('Put *stars* around words to show them in amber.'),
                    RichEditor::make("body.{$locale}")->label('Text')
                        ->toolbarButtons([['bold', 'italic', 'link'], ['h2', 'h3'], ['bulletList', 'orderedList'], ['undo', 'redo']]),
                ]),
            ]),
            Section::make('Search engines')->columnSpanFull()->collapsed(fn (Page $record) => $record->hasOwnText())->schema([
                Translated::tabs(fn (string $locale) => [
                    TextInput::make("meta_title.{$locale}")->label('Title')->maxLength(60),
                    Textarea::make("meta_description.{$locale}")->label('Description')->maxLength(160)->rows(2),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Page'),
                TextColumn::make('title')->wrap(),
                TextColumn::make('updated_at')->label('Last change')->since(),
            ])
            ->paginated(false)
            ->recordActions([EditAction::make()]);
    }

    public static function getRelations(): array
    {
        return [PhotosRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
