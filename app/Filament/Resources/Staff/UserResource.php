<?php

namespace App\Filament\Resources\Staff;

use App\Enums\Role;
use App\Models\User;
use App\Support\Invitation;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** AD-10 */
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'staff member';

    protected static ?string $pluralModelLabel = 'staff';

    protected static ?string $slug = 'staff';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-users';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columnSpanFull()->columns(2)->schema([
                TextInput::make('name')->required()->maxLength(100),
                TextInput::make('email')->email()->required()->maxLength(255)->unique(),
                Select::make('role')
                    ->options(collect(Role::cases())->mapWithKeys(fn (Role $role) => [$role->value => $role->getLabel()]))
                    ->formatStateUsing(fn (?User $record) => $record?->role()?->value)
                    ->required()->live()->dehydrated(false)
                    // Nobody can take away their own access by mistake
                    ->disabled(fn (?User $record) => $record?->is(auth()->user()) ?? false)
                    ->helperText(fn (Get $get) => Role::tryFrom($get('role') ?? '')?->description())
                    ->saveRelationshipsUsing(fn (User $record, string $state) => static::saveRole($record, Role::from($state))),
                Select::make('companies')->relationship('companies', 'name')->multiple()->preload()->required()
                    ->visible(fn (Get $get) => $get('role') === Role::CompanyManager->value),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->description(fn (User $record) => $record->email),
                TextColumn::make('role')->badge()->state(fn (User $record) => $record->role()),
                TextColumn::make('companies.name')->badge()->color('gray')->placeholder('-'),
                TextColumn::make('created_at')->label('Added')->date('j M Y'),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['roles', 'companies']))
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('invite')->label('Email the invitation again')->icon('lucide-mail')
                        ->requiresConfirmation()->modalDescription('Earlier links stop working.')
                        ->action(fn (User $record) => static::sendInvitation($record)),
                    // WhatsApp is how the team talks, and this works before the mail server is set up
                    Action::make('link')->label('Get an invitation link')->icon('lucide-link')
                        ->modalDescription('Send this link only to this person. It lets them choose a password, works once and lasts 24 hours. Earlier links stop working.')
                        ->schema(fn (User $record) => [
                            TextEntry::make('url')->label('Link')->state(Invitation::link($record))->copyable()
                                ->extraAttributes(['style' => 'word-break: break-all']),
                        ])
                        ->modalSubmitAction(false)->modalCancelActionLabel('Close'),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function sendInvitation(User $user): void
    {
        Invitation::email($user)
            ? Notification::make()->success()->title("Invitation emailed to {$user->email}")->send()
            : Notification::make()->danger()->persistent()->title('The invitation email could not be sent')
                ->body('Open the menu next to their name and choose "Get an invitation link" to share it another way.')->send();
    }

    private static function saveRole(User $user, Role $role): void
    {
        $old = $user->role();

        // Someone who stops being a company manager must not keep getting that company's enquiries
        if ($role !== Role::CompanyManager) {
            $user->companies()->detach();
        }

        if ($old === $role) {
            return;
        }

        $user->syncRoles([$role]);

        activity()->performedOn($user)->event('updated')
            ->withChanges(['attributes' => ['role' => $role->getLabel()], 'old' => ['role' => $old?->getLabel()]])
            ->log('role changed');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
