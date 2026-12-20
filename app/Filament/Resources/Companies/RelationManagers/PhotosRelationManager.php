<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use App\Models\Company;
use Closure;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Photos of a company or page (AD-08). Each needs a description for people who cannot see it (NF-03).
 * The models make the smaller WebP copies when a photo is saved.
 */
class PhotosRelationManager extends RelationManager
{
    private const MAX_PHOTOS = 8;

    private const PLACES = [
        'photos' => 'Photo gallery',
        'hero' => 'Large photo at the top',
        'share' => 'Image shown when the page is shared',
    ];

    protected static string $relationship = 'media';

    protected static ?string $title = 'Photos';

    protected static ?string $modelLabel = 'photo';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('collection_name')->label('Where it is used')->options($this->places())->required()
                ->default(array_key_first($this->places()))
                ->helperText('A new top photo or share image replaces the old one.')
                ->rule(fn (): Closure => function (string $attribute, mixed $value, Closure $fail) {
                    if ($value === 'photos' && $this->getOwnerRecord()->media()->where('collection_name', 'photos')->count() >= self::MAX_PHOTOS) {
                        $fail('The gallery already has '.self::MAX_PHOTOS.' photos. Delete one first.');
                    }
                })
                ->hiddenOn('edit'),
            FileUpload::make('file')->label('Photo')->required()->storeFiles(false)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(5120)
                // Larger pictures can run a normal web host out of memory
                ->rule('dimensions:max_width=4500,max_height=4500')
                ->validationMessages(['dimensions' => 'The photo must be at most 4500 pixels wide and high.'])
                ->helperText('JPG, PNG or WebP, 5 MB at most.')
                ->hiddenOn('edit'),
            TextInput::make('custom_properties.alt')->label('Description of the photo')->required()->maxLength(150)
                ->helperText('Say what the photo shows, for example "Phone covers on display in the Wajenzi shop".'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('preview')->label('Photo')->state(fn (Media $record) => $record->getUrl('thumb'))->imageHeight(72),
                TextColumn::make('collection_name')->label('Where it is used')->formatStateUsing(fn (string $state) => self::PLACES[$state] ?? $state),
                TextColumn::make('alt')->label('Description')->state(fn (Media $record) => $record->getCustomProperty('alt'))->wrap(),
            ])
            ->defaultSort('order_column')
            ->reorderable('order_column')
            ->paginated(false)
            ->headerActions([
                CreateAction::make()->label('Add photo')->createAnother(false)->using(
                    fn (array $data) => $this->getOwnerRecord()
                        ->addMedia($data['file']->getRealPath())
                        ->usingName(pathinfo($data['file']->getClientOriginalName(), PATHINFO_FILENAME))
                        ->usingFileName($data['file']->hashName())
                        ->withCustomProperties(['alt' => $data['custom_properties']['alt']])
                        ->toMediaCollection($data['collection_name']),
                ),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    /** Only companies have a gallery and a top photo. */
    private function places(): array
    {
        return $this->getOwnerRecord() instanceof Company ? self::PLACES : ['share' => self::PLACES['share']];
    }
}
