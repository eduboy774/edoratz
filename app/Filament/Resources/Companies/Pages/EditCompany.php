<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditCompany extends EditRecord
{
    protected static string $resource = CompanyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('View on the website')->icon('lucide-external-link')->color('gray')
                ->url(fn () => $this->getRecord()->url, shouldOpenInNewTab: true)
                ->visible(fn () => $this->getRecord()->is_active),
        ];
    }
}
