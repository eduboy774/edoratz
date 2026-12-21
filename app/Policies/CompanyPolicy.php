<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** A company is hidden, not deleted, so its enquiries always keep their company. */
class CompanyPolicy extends ContentPolicy
{
    public function delete(User $user, Model $record): bool
    {
        return false;
    }
}
