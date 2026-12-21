<?php

use App\Enums\Role;
use App\Filament\Widgets\ApplicationCounts;
use App\Filament\Widgets\LatestEnquiries;
use App\Models\AcademyApplication;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

function staff(Role $role): User
{
    return User::factory()->create()->assignRole($role);
}

it('sends guests to the sign-in page', function () {
    $application = AcademyApplication::factory()->create();

    foreach (['/admin', '/admin/enquiries', '/admin/settings', "/admin/applications/{$application->id}/cv"] as $url) {
        $this->get($url)->assertRedirect('/admin/login');
    }
    $this->get('/admin/login')->assertOk();
});

it('refuses a user without a staff role', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
});

it('opens only the screens of each role', function (Role $role, array $allowed) {
    $user = staff($role);
    $company = Company::firstWhere('slug', 'sms');

    if ($role === Role::CompanyManager) {
        $user->companies()->attach($company);
    }

    $screens = [
        'companies' => ['/admin/companies', '/admin/companies/create', "/admin/companies/{$company->id}/edit"],
        'pages' => ['/admin/pages', '/admin/pages/'.Page::first()->id.'/edit'],
        'faqs' => ['/admin/faqs'],
        'programs' => ['/admin/programs'],
        'enquiries' => ['/admin/enquiries', '/admin/enquiries/'.Enquiry::factory()->for($company)->create()->id],
        'applications' => ['/admin/applications', '/admin/applications/'.AcademyApplication::factory()->create()->id],
        'staff' => ['/admin/staff', '/admin/staff/create', "/admin/staff/{$user->id}/edit"],
        'settings' => ['/admin/settings'],
        'activities' => ['/admin/activities'],
    ];

    $this->actingAs($user)->get('/admin')->assertOk();

    foreach ($screens as $name => $urls) {
        foreach ($urls as $url) {
            $open = $this->get($url)->status() === 200;
            expect($open)->toBe(in_array($name, $allowed), "{$role->value} at {$url}");
        }
    }
})->with([
    'super admin' => [Role::SuperAdmin, ['companies', 'pages', 'faqs', 'programs', 'enquiries', 'applications', 'staff', 'settings', 'activities']],
    'editor' => [Role::Editor, ['companies', 'pages', 'faqs', 'programs']],
    'company manager' => [Role::CompanyManager, ['enquiries']],
    'academy officer' => [Role::AcademyOfficer, ['applications']],
]);

it('shows a company manager only the enquiries of their own companies', function () {
    $manager = staff(Role::CompanyManager);
    $manager->companies()->attach($sms = Company::firstWhere('slug', 'sms'));
    $own = Enquiry::factory()->for($sms)->create(['name' => 'Own Visitor']);
    $other = Enquiry::factory()->for(Company::firstWhere('slug', 'host'))->create(['name' => 'Other Visitor']);

    $this->actingAs($manager)->get('/admin/enquiries')->assertSee('Own Visitor')->assertDontSee('Other Visitor');
    $this->get("/admin/enquiries/{$own->id}")->assertOk();
    $this->get("/admin/enquiries/{$other->id}")->assertNotFound();

    expect($manager->can('view', $other))->toBeFalse()->and($manager->can('delete', $own))->toBeFalse();
});

it('shows each dashboard part only to the people who can open it', function (Role $role, bool $enquiries, bool $applications) {
    $this->actingAs(staff($role));

    expect(LatestEnquiries::canView())->toBe($enquiries)->and(ApplicationCounts::canView())->toBe($applications);
})->with([
    [Role::SuperAdmin, true, true], [Role::Editor, false, false],
    [Role::CompanyManager, true, false], [Role::AcademyOfficer, false, true],
]);

it('lets only super admins and academy officers download a CV', function (Role $role, int $status) {
    Storage::fake('cvs')->put('file.pdf', '%PDF-1.4');
    $application = AcademyApplication::factory()->create(['cv_path' => 'file.pdf']);

    $response = $this->actingAs(staff($role))->get("/admin/applications/{$application->id}/cv")->assertStatus($status);

    if ($status === 200) {
        $response->assertDownload($application->reference.'.pdf');
    }
})->with([
    [Role::SuperAdmin, 200], [Role::AcademyOfficer, 200], [Role::Editor, 403], [Role::CompanyManager, 403],
]);
