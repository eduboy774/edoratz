<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEnquiry extends EditRecord
{
    protected static string $resource = EnquiryResource::class;

    public function getTitle(): string
    {
        return "Enquiry from {$this->getRecord()->name}";
    }

    protected function getHeaderActions(): array
    {
        return [EnquiryResource::whatsAppAction(), DeleteAction::make()];
    }
}
