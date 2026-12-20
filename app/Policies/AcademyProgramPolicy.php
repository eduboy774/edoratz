<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** A program that people applied to is closed, not deleted. */
class AcademyProgramPolicy extends ContentPolicy
{
    public function delete(User $user, Model $record): bool
    {
        return $this->viewAny($user) && $record->applications()->doesntExist();
    }
}
