<?php

namespace App\Filament\Resources\Companies;

use App\Filament\Resources\Companies\RelationManagers\FaqsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\PhotosRelationManager;
use App\Filament\Resources\Companies\RelationManagers\PointsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\ServicesRelationManager;
use App\Filament\Support\Translated;
use App\Models\Company;
use App\Rules\TanzanianPhone;
use App\Support\Phone;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/** AD-02 */
class CompanyResource extends Resource
{
    private const ICONS = [
        'lucide-smartphone' => 'Phone', 'lucide-laptop' => 'Laptop', 'lucide-server' => 'Server',
        'lucide-message-square-text' => 'Message', 'lucide-code-xml' => 'Code', 'lucide-graduation-cap' => 'Graduation cap',
        'lucide-spray-can' => 'Spray can', 'lucide-building-2' => 'Building', 'lucide-house' => 'House',
        'lucide-store' => 'Shop', 'lucide-shopping-bag' => 'Shopping bag', 'lucide-truck' => 'Truck',
        'lucide-wrench' => 'Wrench', 'lucide-briefcase' => 'Briefcase', 'lucide-heart' => 'Heart',
    ];

    protected static ?string $model = Company::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Website';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-building-2';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Text')->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(100),
                Translated::tabs(fn (string $locale, bool $required) => [
                    TextInput::make("tagline.{$locale}")->label('Tagline')->required($required)->maxLength(100),
                    Textarea::make("short_description.{$locale}")->label('Short description')->required($required)->maxLength(300)->rows(2)
                        ->helperText('Shown on the company cards.'),
                    Textarea::make("description.{$locale}")->label('Description')->maxLength(1500)->rows(4)
                        ->helperText('2 to 3 sentences at the top of the company page. If empty, the short description is used.'),
                    TextInput::make("cta_label.{$locale}")->label('Button text')->required($required)->maxLength(50),
                ]),
            ]),
            Section::make('Look and contact')->columnSpanFull()->columns(2)->schema([
                Select::make('icon')->options(self::ICONS)->required(),
                ColorPicker::make('accent_color')->required()->default('#22D3EE')->regex('/^#[0-9a-fA-F]{6}$/'),
                TextInput::make('slug')->label('Web address')->prefix('/companies/')->required()->maxLength(50)
                    ->alphaDash()->unique()->disabledOn('edit')
                    ->helperText('Cannot be changed later, so shared links keep working.'),
                TextInput::make('whatsapp_number')->label('Own WhatsApp number')->tel()->rule(new TanzanianPhone)
                    ->dehydrateStateUsing(fn (?string $state) => $state ? ltrim((string) Phone::normalize($state), '+') : null)
                    ->helperText('Leave empty to use the group number.'),
                Toggle::make('is_active')->label('Show on the website')->default(true),
                Toggle::make('is_coming_soon')->label('Coming soon')
                    ->helperText('Replaces the services with a "Notify me" form.'),
            ]),
            Section::make('Search engines')->columnSpanFull()->collapsed()->schema([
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
                TextColumn::make('name')->searchable()->description(fn (Company $record) => $record->tagline),
                TextColumn::make('services_count')->counts('services')->label('Services'),
                ToggleColumn::make('is_active')->label('Shown'),
                ToggleColumn::make('is_coming_soon')->label('Coming soon'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->recordActions([
                Action::make('view')->label('View')->icon('lucide-external-link')->color('gray')
                    ->url(fn (Company $record) => $record->url, shouldOpenInNewTab: true)
                    ->visible(fn (Company $record) => $record->is_active),
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ServicesRelationManager::class,
            PointsRelationManager::class,
            FaqsRelationManager::class,
            PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
