<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\StaffInvitation;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Password;
use Throwable;

/** Lets a new staff member choose their own password (AD-10). A new link replaces the previous one. */
class Invitation
{
    public static function link(User $user): string
    {
        return Filament::getPanel('admin')->getResetPasswordUrl(Password::broker()->createToken($user), $user);
    }

    /** Returns false when the mail server refuses, so the admin can share the link another way. */
    public static function email(User $user): bool
    {
        try {
            $user->notify(new StaffInvitation(static::link($user)));

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
