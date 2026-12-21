<?php

namespace App\Filament\Resources\SitePages\Pages;

use App\Filament\Resources\SitePages\PageResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    public function getTitle(): string
    {
        return "Edit {$this->getRecord()->name} page";
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')->label('View on the website')->icon('lucide-external-link')->color('gray')
                ->url(fn () => $this->getRecord()->url, shouldOpenInNewTab: true),
        ];
    }
}
