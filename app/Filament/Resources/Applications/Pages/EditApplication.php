<?php

namespace App\Filament\Resources\Applications\Pages;

use App\Filament\Resources\Applications\ApplicationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApplication extends EditRecord
{
    protected static string $resource = ApplicationResource::class;

    public function getTitle(): string
    {
        return "Application {$this->getRecord()->reference}";
    }

    protected function getHeaderActions(): array
    {
        return [
            ApplicationResource::cvAction()->label('Download CV'),
            ApplicationResource::whatsAppAction(),
            DeleteAction::make()->modalDescription('This also deletes the CV. It cannot be undone.'),
        ];
    }
}
