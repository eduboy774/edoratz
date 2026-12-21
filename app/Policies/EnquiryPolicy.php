<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Enquiry;
use App\Models\User;

/** Super admins see every enquiry; company managers only those of their own companies. */
class EnquiryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(Role::SuperAdmin, Role::CompanyManager);
    }

    public function view(User $user, Enquiry $enquiry): bool
    {
        return $user->hasRole(Role::SuperAdmin)
            || ($user->hasRole(Role::CompanyManager) && $user->companies()->whereKey($enquiry->company_id)->exists());
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Enquiry $enquiry): bool
    {
        return $this->view($user, $enquiry);
    }

    /** For people who ask Edora to remove their details. */
    public function delete(User $user, Enquiry $enquiry): bool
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
