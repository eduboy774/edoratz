<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected static ?string $title = 'Invite staff';

    protected static bool $canCreateAnother = false;

    /** A random password nobody knows, until the person chooses their own. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return [...$data, 'password' => Str::password(40)];
    }

    protected function afterCreate(): void
    {
        UserResource::sendInvitation($this->getRecord());
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
