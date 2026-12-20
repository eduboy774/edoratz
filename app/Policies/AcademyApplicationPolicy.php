<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\AcademyApplication;
use App\Models\User;

class AcademyApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(Role::SuperAdmin, Role::AcademyOfficer);
    }

    /** Also decides who can download the CV. */
    public function view(User $user, AcademyApplication $application): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, AcademyApplication $application): bool
    {
        return $this->viewAny($user);
    }

    /** For people who ask Edora to remove their details. */
    public function delete(User $user, AcademyApplication $application): bool
    {
        return $user->hasRole(Role::SuperAdmin);
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }

    public function reorder(User $user): bool
    {
        return false;
    }
}
