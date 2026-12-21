<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * The real starting content, safe to run on the live site.
 * Running it again only adds what is missing; it never overwrites edits made in the admin panel.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            SuperAdminSeeder::class,
            CompanySeeder::class,
            PageSeeder::class,
        ]);
    }
}
