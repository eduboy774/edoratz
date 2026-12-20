<?php

namespace App\Filament\Support;

use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

/** Filters a list by the day a record arrived. */
class DateRangeFilter
{
    public static function make(): Filter
    {
        return Filter::make('received')
            ->schema([DatePicker::make('from')->label('Received from'), DatePicker::make('until')->label('Received until')])
            ->query(fn (Builder $query, array $data) => $query
                ->when($data['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
                ->when($data['until'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date)))
            ->indicateUsing(fn (array $data) => array_filter([
                ($data['from'] ?? null) ? "From {$data['from']}" : null,
                ($data['until'] ?? null) ? "Until {$data['until']}" : null,
            ]));
    }
}
