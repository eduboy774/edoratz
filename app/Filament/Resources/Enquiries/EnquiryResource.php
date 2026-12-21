<?php

namespace App\Filament\Resources\Enquiries;

use App\Enums\EnquiryStatus;
use App\Enums\Role;
use App\Filament\Support\DateRangeFilter;
use App\Models\Enquiry;
use App\Models\User;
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

/** AD-05 */
class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;

    protected static string|BackedEnum|null $navigationIcon = 'lucide-inbox';

    protected static ?int $navigationSort = -1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user());
    }

    /** How many still need an answer. */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->where('status', EnquiryStatus::New)->count() ?: null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Enquiry')->columnSpanFull()->columns(3)->schema([
                TextEntry::make('name'),
                TextEntry::make('phone')->url(fn (Enquiry $record) => "tel:{$record->phone}"),
                TextEntry::make('email')->placeholder('Not given')->url(fn (Enquiry $record) => $record->email ? "mailto:{$record->email}" : null),
                TextEntry::make('company.name')->label('Company'),
                TextEntry::make('service.title')->label('Service')->placeholder('Any service'),
                TextEntry::make('created_at')->label('Received')->dateTime('j M Y, H:i'),
                TextEntry::make('message')->columnSpanFull()->formatStateUsing(fn (string $state) => new HtmlString(nl2br(e($state)))),
            ]),
            Section::make('Follow-up')->columnSpanFull()->columns(2)->schema([
                Select::make('status')->options(EnquiryStatus::class)->required()->selectablePlaceholder(false),
                Select::make('assigned_to')->label('Assigned to')->placeholder('Nobody')
                    ->options(fn (Enquiry $record) => static::assignees($record)),
                Textarea::make('notes')->columnSpanFull()->rows(5)->maxLength(5000)->helperText('Only staff can see this.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Received')->dateTime('j M, H:i')->sortable(),
                TextColumn::make('name')->searchable()->description(fn (Enquiry $record) => $record->phone),
                TextColumn::make('phone')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('company.name')->label('Company')->description(fn (Enquiry $record) => $record->service?->title),
                TextColumn::make('message')->limit(60)->searchable()->toggleable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('assignee.name')->label('Assigned to')->placeholder('Nobody')->toggleable(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['company', 'service', 'assignee']))
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('company')->relationship('company', 'name', fn (Builder $query) => $query
                    ->when(! auth()->user()->hasRole(Role::SuperAdmin), fn (Builder $query) => $query->whereKey(auth()->user()->companies()->pluck('companies.id')))),
                SelectFilter::make('status')->options(EnquiryStatus::class),
                DateRangeFilter::make(),
            ])
            ->recordActions([static::whatsAppAction(), EditAction::make()->label('Open')]);
    }

    public static function whatsAppAction(): Action
    {
        return Action::make('whatsapp')->label('WhatsApp')->icon('lucide-message-circle')->color('success')
            ->url(fn (Enquiry $record) => WhatsApp::reply($record->name, $record->phone), shouldOpenInNewTab: true);
    }

    /** @return array<int, string> the people who can see this enquiry */
    private static function assignees(Enquiry $enquiry): array
    {
        return User::whereHas('roles', fn (Builder $query) => $query->where('name', Role::SuperAdmin->value))->get()
            ->merge($enquiry->company->managers)
            ->when($enquiry->assignee, fn ($staff) => $staff->push($enquiry->assignee))
            ->pluck('name', 'id')->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEnquiries::route('/'),
            'edit' => Pages\EditEnquiry::route('/{record}'),
        ];
    }
}
