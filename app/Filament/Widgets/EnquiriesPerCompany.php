<?php

namespace App\Filament\Widgets;

use App\Enums\EnquiryStatus;
use App\Enums\Role;
use App\Models\Company;
use App\Models\Enquiry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/** AD-01: how many enquiries each company received */
class EnquiriesPerCompany extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->can('viewAny', Enquiry::class);
    }

    public function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->heading('Enquiries per company')
            ->query(Company::query()
                ->when(! $user->hasRole(Role::SuperAdmin), fn (Builder $query) => $query->whereKey($user->companies()->pluck('companies.id')))
                ->withCount([
                    'enquiries as today_count' => fn (Builder $query) => $query->where('created_at', '>=', today()),
                    'enquiries as week_count' => fn (Builder $query) => $query->where('created_at', '>=', now()->startOfWeek()),
                    'enquiries as waiting_count' => fn (Builder $query) => $query->where('status', EnquiryStatus::New),
                ])
                ->orderBy('sort_order'))
            ->columns([
                TextColumn::make('name')->label('Company'),
                TextColumn::make('today_count')->label('Today'),
                TextColumn::make('week_count')->label('This week'),
                TextColumn::make('waiting_count')->label('Not answered yet')->badge()
                    ->color(fn (int $state) => $state ? 'warning' : 'gray'),
            ])
            ->paginated(false);
    }
}
