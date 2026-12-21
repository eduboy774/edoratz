<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Creates the first super admin from ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in .env. */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        ['name' => $name, 'email' => $email, 'password' => $password] = config('edora.admin');

        if (blank($email) || blank($password)) {
            $this->command?->warn('No super admin created: set ADMIN_EMAIL and ADMIN_PASSWORD in .env, then run this again.');

            return;
        }

        // An existing account keeps its current password.
        User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => $password])
            ->assignRole(Role::SuperAdmin);
    }
}
