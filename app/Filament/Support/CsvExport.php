<?php

namespace App\Filament\Support;

use BackedEnum;
use Closure;
use DateTimeInterface;
use Filament\Actions\Action;
use Filament\Support\Contracts\HasLabel;
use Filament\Tables\Contracts\HasTable;

/** Downloads what the table shows, with its search and filters applied (AD-05, AD-07). */
class CsvExport
{
    /** @param  array<string, string|Closure>  $columns  heading => attribute, or a function of the record */
    public static function make(string $name, array $columns): Action
    {
        return Action::make('export')
            ->label('Export CSV')
            ->icon('lucide-download')
            ->color('gray')
            ->action(fn (HasTable $livewire) => response()->streamDownload(function () use ($livewire, $columns) {
                $file = fopen('php://output', 'w');
                fwrite($file, "\u{FEFF}"); // tells Excel the file is UTF-8
                fputcsv($file, array_keys($columns), escape: '');

                foreach ($livewire->getTableQueryForExport()->reorder()->lazyByIdDesc(500) as $record) {
                    fputcsv($file, array_map(
                        fn ($column) => self::cell($column instanceof Closure ? $column($record) : data_get($record, $column)),
                        $columns,
                    ), escape: '');
                }

                fclose($file);
            }, $name.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']));
    }

    private static function cell(mixed $value): string
    {
        $text = (string) match (true) {
            $value instanceof HasLabel => $value->getLabel(),
            $value instanceof BackedEnum => $value->value,
            $value instanceof DateTimeInterface => $value->format('Y-m-d H:i'),
            default => $value,
        };

        // Excel runs cells that start with these signs as formulas, and visitors write this text.
        // A plain +255 phone number is safe.
        return preg_match('/^[=+\-@\t\r]/', $text) && ! preg_match('/^\+\d+$/D', $text) ? "'".$text : $text;
    }
}
