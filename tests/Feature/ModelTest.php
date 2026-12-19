<?php

use App\Enums\ApplicationStatus;
use App\Enums\EnquiryStatus;
use App\Models\AcademyApplication;
use App\Models\AcademyProgram;
use App\Models\Company;
use App\Models\CompanyPoint;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\QueryException;

it('has a working factory for every table', function (string $model) {
    expect($model::factory()->create()->fresh())->toBeInstanceOf($model);
})->with([
    Company::class, Service::class, CompanyPoint::class, Faq::class, Page::class,
    Enquiry::class, AcademyProgram::class, AcademyApplication::class,
]);

it('shows text in the current language and falls back to English', function () {
    $service = Service::factory()->create(['title' => ['en' => 'Phones', 'sw' => 'Simu'], 'description' => ['en' => 'English only']]);

    app()->setLocale('sw');

    expect($service->title)->toBe('Simu')->and($service->description)->toBe('English only');
});

it('starts enquiries as new and applications as received', function () {
    expect(Enquiry::factory()->create()->fresh()->status)->toBe(EnquiryStatus::New)
        ->and(AcademyApplication::factory()->create()->fresh()->status)->toBe(ApplicationStatus::Received);
});

it('numbers applications from 0001 each year', function () {
    $this->travelTo('2027-03-01');
    expect(AcademyApplication::factory()->create()->reference)->toBe('EA-2027-0001')
        ->and(AcademyApplication::factory()->create()->reference)->toBe('EA-2027-0002');

    AcademyApplication::query()->latest('id')->first()->forceFill(['reference' => 'EA-2027-9999'])->save();
    expect(AcademyApplication::factory()->create()->reference)->toBe('EA-2027-10000')
        ->and(AcademyApplication::factory()->create()->reference)->toBe('EA-2027-10001');

    $this->travelTo('2028-01-01');
    expect(AcademyApplication::factory()->create()->reference)->toBe('EA-2028-0001');
});

it('keeps enquiries when a service is deleted and blocks deleting a company that has enquiries', function () {
    $service = Service::factory()->create();
    $enquiry = Enquiry::factory()->for($service->company)->for($service)->create();

    $service->delete();
    expect($enquiry->fresh()->service_id)->toBeNull();

    expect(fn () => $enquiry->company->delete())->toThrow(QueryException::class);
});

it('links company managers to their companies', function () {
    $company = Company::factory()->create();
    $manager = User::factory()->create();
    $manager->companies()->attach($company);

    expect($company->managers->sole()->is($manager))->toBeTrue();
});
