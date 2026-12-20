<?php

namespace App\Filament\Resources\Applications;

use App\Enums\ApplicationStatus;
use App\Filament\Support\DateRangeFilter;
use App\Models\AcademyApplication;
use App\Support\WhatsApp;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use UnitEnum;

/** AD-07 */
class ApplicationResource extends Resource
{
    protected static ?string $model = AcademyApplication::class;

    protected static ?string $modelLabel = 'application';

    protected static string|UnitEnum|null $navigationGroup = 'Academy';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-user-round-check';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->where('status', ApplicationStatus::Received)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Applicant')->columnSpanFull()->columns(3)->schema([
                TextEntry::make('full_name'),
                TextEntry::make('phone')->url(fn (AcademyApplication $record) => "tel:{$record->phone}"),
                TextEntry::make('email')->url(fn (AcademyApplication $record) => "mailto:{$record->email}"),
                TextEntry::make('program.title')->label('Program'),
                TextEntry::make('region'),
                TextEntry::make('gender')->placeholder('Not given')->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextEntry::make('institution'),
                TextEntry::make('course')->label('Course studied'),
                TextEntry::make('graduation_year'),
                TextEntry::make('created_at')->label('Received')->dateTime('j M Y, H:i'),
                TextEntry::make('motivation')->label('Why they want to join')->columnSpanFull()->formatStateUsing(fn (string $state) => new HtmlString(nl2br(e($state)))),
            ]),
            Section::make('Follow-up')->columnSpanFull()->schema([
                Select::make('status')->options(ApplicationStatus::class)->required()->selectablePlaceholder(false),
                Textarea::make('notes')->rows(5)->maxLength(5000)->helperText('Only staff can see this.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->searchable(),
                TextColumn::make('full_name')->label('Name')->searchable()->description(fn (AcademyApplication $record) => $record->phone),
                TextColumn::make('phone')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('program.title')->label('Program')->wrap(),
                TextColumn::make('region')->toggleable(),
                TextColumn::make('created_at')->label('Received')->dateTime('j M, H:i')->sortable(),
                TextColumn::make('status')->badge(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with('program'))
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('program')->relationship('program', 'title')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->title),
                SelectFilter::make('status')->options(ApplicationStatus::class),
                DateRangeFilter::make(),
            ])
            ->recordActions([static::cvAction(), EditAction::make()->label('Open')]);
    }

    public static function cvAction(): Action
    {
        return Action::make('cv')->label('CV')->icon('lucide-file-down')->color('gray')
            ->url(fn (AcademyApplication $record) => route('filament.admin.cv', $record));
    }

    public static function whatsAppAction(): Action
    {
        return Action::make('whatsapp')->label('WhatsApp')->icon('lucide-message-circle')->color('success')
            ->url(fn (AcademyApplication $record) => WhatsApp::reply($record->full_name, $record->phone), shouldOpenInNewTab: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'edit' => Pages\EditApplication::route('/{record}'),
        ];
    }
}
