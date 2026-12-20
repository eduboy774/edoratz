<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Models\Enquiry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** AD-01: the latest 10 enquiries */
class LatestEnquiries extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->can('viewAny', Enquiry::class);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Latest enquiries')
            ->query(EnquiryResource::getEloquentQuery()->with('company')->latest()->latest('id')->limit(10))
            ->columns([
                TextColumn::make('created_at')->label('Received')->since(),
                TextColumn::make('name'),
                TextColumn::make('company.name')->label('Company'),
                TextColumn::make('message')->limit(60),
                TextColumn::make('status')->badge(),
            ])
            ->recordUrl(fn (Enquiry $record) => EnquiryResource::getUrl('edit', ['record' => $record]))
            ->paginated(false);
    }
}
