<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\UserResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // For someone who lost their phone and recovery codes. Your own is in your profile, where it asks for a code.
            Action::make('resetTwoStep')->label('Turn off two-step sign-in')->color('gray')
                ->visible(fn (User $record) => filled($record->getAppAuthenticationSecret()) && ! $record->is(auth()->user()))
                ->requiresConfirmation()
                ->modalDescription('Check that it is really them asking. They can then sign in with only their password.')
                ->successNotificationTitle('Two-step sign-in is off')
                ->action(function (User $record, Action $action) {
                    $record->saveAppAuthenticationSecret(null);
                    $record->saveAppAuthenticationRecoveryCodes(null);
                    activity()->performedOn($record)->event('updated')->log('two-step sign-in turned off');
                    $action->success();
                }),
            DeleteAction::make(),
        ];
    }
}
