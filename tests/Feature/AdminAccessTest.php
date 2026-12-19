<?php

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;

beforeEach(fn () => $this->seed(RoleSeeder::class));

it('sends guests to the sign-in page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk();
});

it('refuses a user without a staff role', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('lets every staff role in', function (Role $role) {
    $this->actingAs(User::factory()->create()->assignRole($role))->get('/admin')->assertOk();
})->with(Role::cases());
