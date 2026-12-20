<?php

namespace App\Support;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Backup\Notifications\Notifiable;
use Throwable;

/** Backup problems are emailed to every super admin. */
class BackupNotifiable extends Notifiable
{
    public function routeNotificationForMail(): string|array
    {
        try {
            $emails = User::whereHas('roles', fn (Builder $query) => $query->where('name', Role::SuperAdmin->value))->pluck('email')->all();
        } catch (Throwable $e) {
            // The database may be the very thing that is broken
            report($e);
            $emails = [];
        }

        return $emails ?: parent::routeNotificationForMail();
    }
}
