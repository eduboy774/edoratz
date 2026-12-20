<?php

namespace App\Filament\Resources\Activities;

use App\Models\User;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/** AD-11: who changed what and when. Nothing here can be edited. */
class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static ?string $modelLabel = 'change';

    protected static ?string $navigationLabel = 'Activity log';

    protected static ?string $pluralModelLabel = 'activity log';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-history';

    protected static ?int $navigationSort = 3;

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('who')->state(fn (Activity $record) => self::who($record)),
            TextEntry::make('created_at')->label('When')->dateTime('j M Y, H:i'),
            TextEntry::make('what')->state(fn (Activity $record) => self::what($record)),
            TextEntry::make('description')->label('Change'),
            KeyValueEntry::make('before')->state(fn (Activity $record) => self::values($record, 'old'))->columnSpanFull(),
            KeyValueEntry::make('after')->state(fn (Activity $record) => self::values($record, 'attributes'))->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('j M Y, H:i')->sortable(),
                TextColumn::make('who')->state(fn (Activity $record) => self::who($record)),
                TextColumn::make('description')->label('Change')->wrap(),
                TextColumn::make('what')->state(fn (Activity $record) => self::what($record))->wrap(),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['causer', 'subject']))
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('causer_id')->label('Who')->options(fn () => User::orderBy('name')->pluck('name', 'id')),
            ])
            ->recordActions([ViewAction::make()]);
    }

    private static function who(Activity $activity): string
    {
        return $activity->causer?->name ?? 'Deleted staff member';
    }

    /** "Company: Edora SMS", or only "Enquiry 12" so a visitor's name is not repeated here. */
    private static function what(Activity $activity): string
    {
        if (! $activity->subject_type) {
            return 'Site settings';
        }

        $type = Str::headline(class_basename($activity->subject_type));
        $subject = $activity->subject;
        $name = $subject?->name ?? $subject?->title ?? $subject?->question;

        return $name && $type !== 'Enquiry' ? "{$type}: {$name}" : "{$type} {$activity->subject_id}";
    }

    /** @return array<string, string> "title (en)" => text */
    private static function values(Activity $activity, string $side): array
    {
        $values = [];

        foreach ($activity->attribute_changes[$side] ?? [] as $key => $value) {
            foreach (is_array($value) ? $value : ['' => $value] as $locale => $text) {
                $values[Str::headline($key).($locale === '' ? '' : " ({$locale})")] = match (true) {
                    is_bool($text) => $text ? 'Yes' : 'No',
                    is_array($text) => json_encode($text),
                    default => (string) $text,
                };
            }
        }

        return $values;
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListActivities::route('/')];
    }
}
