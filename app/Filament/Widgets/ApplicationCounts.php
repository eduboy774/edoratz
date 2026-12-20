<?php

namespace App\Filament\Widgets;

use App\Enums\ApplicationStatus;
use App\Models\AcademyApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** AD-01: new Academy applications */
class ApplicationCounts extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Academy applications';

    public static function canView(): bool
    {
        return auth()->user()->can('viewAny', AcademyApplication::class);
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Today', AcademyApplication::where('created_at', '>=', today())->count()),
            Stat::make('This week', AcademyApplication::where('created_at', '>=', now()->startOfWeek())->count()),
            Stat::make('Not looked at yet', AcademyApplication::where('status', ApplicationStatus::Received)->count()),
        ];
    }
}
