<?php

namespace App\Filament\Resources\Companies\Pages;

use App\Filament\Resources\Companies\CompanyResource;
use App\Models\Company;
use Filament\Resources\Pages\CreateRecord;

class CreateCompany extends CreateRecord
{
    protected static string $resource = CompanyResource::class;

    protected static bool $canCreateAnother = false;

    /** A new company goes last in the list. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [...$data, 'sort_order' => Company::max('sort_order') + 1];
    }

    /** Services, questions and photos are added on the edit screen. */
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
