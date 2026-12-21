<?php

use App\Enums\Role;
use App\Models\Company;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(fn () => config(['edora.admin' => ['name' => 'Boss', 'email' => 'boss@example.com', 'password' => 'a-long-password']]));

it('seeds the seven companies, their services and the pages in both languages', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Company::visible()->pluck('slug')->all())
        ->toBe(['tonics', 'host', 'sms', 'systems', 'academy', 'cosmetics', 'apartments'])
        ->and(Page::pluck('key')->sort()->values()->all())->toBe(['about', 'companies', 'contact', 'home', 'privacy']);

    Company::with('services')->get()->each(function (Company $company) {
        expect($company->services)->not->toBeEmpty();

        foreach (['tagline', 'short_description', 'cta_label'] as $field) {
            expect($company->getTranslations($field))->toHaveKeys(['en', 'sw']);
        }
    });
});

it('hides services that Edora has not confirmed', function () {
    $this->seed(DatabaseSeeder::class);

    [$unconfirmed, $confirmed] = Service::all()->partition(fn (Service $service) => str_contains($service->title, '[TBC]'));

    expect($unconfirmed)->toHaveCount(6)
        ->and($unconfirmed->where('is_active', true))->toBeEmpty()
        ->and($confirmed->where('is_active', false))->toBeEmpty();
});

it('can run again without duplicating content or overwriting edits', function () {
    $this->seed(DatabaseSeeder::class);
    $services = Service::count();
    Company::firstWhere('slug', 'tonics')->update(['tagline' => ['en' => 'Edited', 'sw' => 'Imebadilishwa']]);
    User::firstWhere('email', 'boss@example.com')->update(['password' => 'changed-password']);

    $this->seed(DatabaseSeeder::class);

    expect(Company::count())->toBe(7)
        ->and(Service::count())->toBe($services)
        ->and(Company::firstWhere('slug', 'tonics')->tagline)->toBe('Edited')
        ->and(Hash::check('changed-password', User::sole()->password))->toBeTrue();
});

it('creates the super admin from the .env values with a hashed password', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::sole();

    expect($admin->email)->toBe('boss@example.com')
        ->and($admin->hasRole(Role::SuperAdmin))->toBeTrue()
        ->and($admin->password)->not->toBe('a-long-password')
        ->and(Hash::check('a-long-password', $admin->password))->toBeTrue();
});

it('creates no admin when the .env values are empty', function () {
    config(['edora.admin.password' => null]);

    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(0);
});
