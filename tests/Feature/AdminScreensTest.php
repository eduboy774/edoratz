<?php

use App\Enums\ApplicationStatus;
use App\Enums\EnquiryStatus;
use App\Enums\Role;
use App\Filament\Pages\ManageSettings;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\Applications\Pages\EditApplication;
use App\Filament\Resources\Applications\Pages\ListApplications;
use App\Filament\Resources\Companies\Pages\CreateCompany;
use App\Filament\Resources\Companies\Pages\EditCompany;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\Companies\RelationManagers\FaqsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\PhotosRelationManager;
use App\Filament\Resources\Companies\RelationManagers\PointsRelationManager;
use App\Filament\Resources\Companies\RelationManagers\ServicesRelationManager;
use App\Filament\Resources\Enquiries\Pages\EditEnquiry;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Filament\Resources\Programs\Pages\ManagePrograms;
use App\Filament\Resources\SitePages\Pages\EditPage;
use App\Filament\Resources\Staff\Pages\CreateUser;
use App\Filament\Resources\Staff\Pages\EditUser;
use App\Filament\Resources\Staff\Pages\ListUsers;
use App\Filament\Widgets\ApplicationCounts;
use App\Filament\Widgets\EnquiriesPerCompany;
use App\Filament\Widgets\LatestEnquiries;
use App\Models\AcademyApplication;
use App\Models\AcademyProgram;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\User;
use App\Notifications\StaffInvitation;
use App\Settings\SiteSettings;
use App\Support\Invitation;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->admin = User::factory()->create(['name' => 'Admin Person'])->assignRole(Role::SuperAdmin);
    $this->actingAs($this->admin);
    $this->sms = Company::firstWhere('slug', 'sms');
});

/** A list under a company, as it appears on the company's edit screen */
function under(Company|Page $owner, string $manager)
{
    return Livewire::test($manager, ['ownerRecord' => $owner, 'pageClass' => $owner instanceof Page ? EditPage::class : EditCompany::class]);
}

it('lets an editor change a company in both languages and shows it on the site', function () {
    $this->actingAs(User::factory()->create()->assignRole(Role::Editor));

    Livewire::test(EditCompany::class, ['record' => $this->sms->id])
        ->assertFormSet(['tagline.en' => 'Bulk SMS for businesses', 'slug' => 'sms'])
        ->fillForm(['tagline.en' => 'SMS that reach people', 'tagline.sw' => 'SMS zinazofika', 'whatsapp_number' => '0683 917 003'])
        ->call('save')->assertHasNoFormErrors();

    expect($this->sms->refresh()->getTranslations('tagline'))->toBe(['en' => 'SMS that reach people', 'sw' => 'SMS zinazofika'])
        ->and($this->sms->whatsapp_number)->toBe('255683917003');

    $this->get('/companies/sms')->assertSee('SMS that reach people');
});

it('requires English but not Kiswahili', function () {
    Livewire::test(EditCompany::class, ['record' => $this->sms->id])
        ->fillForm(['tagline.en' => '', 'tagline.sw' => ''])->call('save')
        ->assertHasFormErrors(['tagline.en' => 'required'])->assertHasNoFormErrors(['tagline.sw']);
});

it('adds a company at the end of the list', function () {
    Livewire::test(CreateCompany::class)->fillForm([
        'name' => 'Edora Test', 'slug' => 'test', 'icon' => 'lucide-store', 'accent_color' => '#22D3EE',
        'tagline.en' => 'Tagline', 'short_description.en' => 'Short', 'cta_label.en' => 'Ask us',
    ])->call('create')->assertHasNoFormErrors();

    expect(Company::visible()->get()->last()->slug)->toBe('test');
    $this->get('/companies/test')->assertOk()->assertSee('Ask us');

    Livewire::test(CreateCompany::class)->fillForm(['slug' => 'test'])->call('create')->assertHasFormErrors(['slug' => 'unique']);
});

it('reorders, hides and marks companies from the list', function () {
    $ids = Company::orderBy('sort_order')->pluck('id')->reverse()->values()->all();

    Livewire::test(ListCompanies::class)
        ->call('reorderTable', $ids)
        ->call('updateTableColumnState', 'is_coming_soon', (string) $this->sms->id, true)
        ->assertTableActionDoesNotExist('delete');

    expect(Company::orderBy('sort_order')->pluck('id')->all())->toBe($ids)->and($this->sms->refresh()->is_coming_soon)->toBeTrue();
});

it('manages services, reasons and questions under a company', function () {
    under($this->sms, ServicesRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['title.en' => 'SMS support', 'title.sw' => 'Msaada wa SMS'])->assertHasNoFormErrors();
    under($this->sms, PointsRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['title.en' => 'Fast replies', 'text.en' => 'We answer quickly'])->assertHasNoFormErrors();
    under($this->sms, FaqsRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['question.en' => 'How do I start?', 'answer.en' => 'Send us a message'])->assertHasNoFormErrors();

    $this->get('/companies/sms')->assertSee('SMS support')->assertSee('Fast replies')->assertSee('How do I start?');

    $service = $this->sms->services()->get()->last();
    expect($service->getTranslation('title', 'sw'))->toBe('Msaada wa SMS');

    under($this->sms, ServicesRelationManager::class)
        ->callAction(TestAction::make('edit')->table($service), ['title.en' => 'SMS help'])->assertHasNoFormErrors()
        ->callAction(TestAction::make('delete')->table($this->sms->services()->first()));

    expect($service->refresh()->getTranslations('title'))->toBe(['en' => 'SMS help', 'sw' => 'Msaada wa SMS']);
});

it('turns an uploaded photo into WebP copies and needs a description', function () {
    Storage::fake('public');
    $photo = fn () => UploadedFile::fake()->image('shop front.jpg', 1600, 1200);

    under($this->sms, PhotosRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['collection_name' => 'photos', 'file' => $photo(), 'custom_properties.alt' => ''])
        ->assertHasFormErrors(['custom_properties.alt' => 'required']);

    under($this->sms, PhotosRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['collection_name' => 'photos', 'file' => $photo(), 'custom_properties.alt' => 'The shop front'])
        ->assertHasNoFormErrors();

    $media = $this->sms->refresh()->getFirstMedia('photos');
    expect($media->getUrl('web'))->toEndWith('.webp');
    Storage::disk('public')->assertExists($media->getPathRelativeToRoot('thumb'));
    $this->get('/companies/sms')->assertSee('alt="The shop front"', false);

    under($this->sms, PhotosRelationManager::class)
        ->callAction(TestAction::make('edit')->table($media), ['custom_properties.alt' => 'Our shop'])->assertHasNoFormErrors();
    expect($media->refresh()->getCustomProperty('alt'))->toBe('Our shop');
});

it('refuses other file types and a ninth gallery photo', function () {
    Storage::fake('public');

    under($this->sms, PhotosRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['collection_name' => 'photos', 'file' => UploadedFile::fake()->create('a.svg', 1, 'image/svg+xml'), 'custom_properties.alt' => 'x'])
        ->assertHasFormErrors(['file']);

    foreach (range(1, 8) as $i) {
        $this->sms->addMedia(UploadedFile::fake()->image("{$i}.jpg", 20, 20))->toMediaCollection('photos');
    }

    under($this->sms, PhotosRelationManager::class)
        ->callAction(TestAction::make('create')->table(), ['collection_name' => 'photos', 'file' => UploadedFile::fake()->image('9.jpg'), 'custom_properties.alt' => 'x'])
        ->assertHasFormErrors(['collection_name']);
});

it('edits a page and cleans unsafe text', function () {
    $about = Page::firstWhere('key', 'about');

    Livewire::test(EditPage::class, ['record' => $about->id])
        ->fillForm(['title.en' => 'About *Edora*', 'body.en' => '<h2>Our story</h2><p>New text</p><script>steal()</script>'])
        ->call('save')->assertHasNoFormErrors();

    $this->get('/about')->assertSee('<span class="text-amber">Edora</span>', false)->assertSee('New text')->assertDontSee('steal()');
});

it('keeps the headings, lists and links of a page that is saved without changes', function (string $key) {
    $page = Page::firstWhere('key', $key);
    $tags = fn () => array_map(fn (string $html) => preg_match_all('/<(h2|h3|li|a|strong)\b/', $html), $page->refresh()->getTranslations('body'));
    $before = $tags();

    Livewire::test(EditPage::class, ['record' => $page->id])->call('save')->assertHasNoFormErrors();

    expect($tags())->toBe($before);
})->with(['home', 'about', 'privacy']);

it('lists only group questions on their own screen', function () {
    $company = Faq::factory()->for($this->sms)->create();

    Livewire::test(ManageFaqs::class)->assertCanNotSeeTableRecords([$company])
        ->callAction('create', ['question.en' => 'Where is Edora?', 'answer.en' => 'In Dodoma'])->assertHasNoFormErrors();

    $this->get('/contact')->assertSee('Where is Edora?');
});

it('creates a program that people can apply to, and keeps it while it has applications', function () {
    Livewire::test(ManagePrograms::class)
        ->callAction('create', ['title.en' => 'Web development', 'mode' => 'onsite', 'is_open' => true])->assertHasNoFormErrors();

    $program = AcademyProgram::sole();
    $this->get('/academy/apply')->assertSee('Web development');

    Livewire::test(ManagePrograms::class)->assertActionVisible(TestAction::make('delete')->table($program));
    AcademyApplication::factory()->for($program, 'program')->create();
    Livewire::test(ManagePrograms::class)->assertActionHidden(TestAction::make('delete')->table($program));
});

it('filters enquiries by company, status and date', function () {
    $host = Company::firstWhere('slug', 'host');
    $new = Enquiry::factory()->for($this->sms)->create();
    $won = Enquiry::factory()->for($this->sms)->create(['status' => EnquiryStatus::Won]);
    $old = Enquiry::factory()->for($host)->create(['created_at' => now()->subMonth()]);

    Livewire::test(ListEnquiries::class)->assertCanSeeTableRecords([$new, $won, $old])
        ->filterTable('company', $this->sms->id)->assertCanNotSeeTableRecords([$old])
        ->filterTable('status', 'won')->assertCanSeeTableRecords([$won])->assertCanNotSeeTableRecords([$new])
        ->resetTableFilters()
        ->filterTable('received', ['from' => now()->subDay()->toDateString()])->assertCanSeeTableRecords([$new, $won])->assertCanNotSeeTableRecords([$old]);
});

it('follows up an enquiry without letting staff change what the visitor wrote', function () {
    $enquiry = Enquiry::factory()->for($this->sms)->create(['message' => 'Original message', 'phone' => '+255766577780', 'name' => 'Asha']);

    Livewire::test(EditEnquiry::class, ['record' => $enquiry->id])->assertSee('Original message')
        ->fillForm(['status' => 'contacted', 'notes' => 'Called back', 'assigned_to' => $this->admin->id])
        ->set('data.message', 'Changed')
        ->assertActionHasUrl('whatsapp', 'https://wa.me/255766577780?text=Hello%20Asha%2C%20this%20is%20Edora.%20')
        ->call('save')->assertHasNoFormErrors();

    expect($enquiry->refresh())->status->toBe(EnquiryStatus::Contacted)->notes->toBe('Called back')
        ->assigned_to->toBe($this->admin->id)->message->toBe('Original message');
});

it('keeps line breaks in visitors\' text but never runs their HTML', function () {
    $text = "First line\n<script>alert(1)</script>";
    $enquiry = Enquiry::factory()->for($this->sms)->create(['message' => $text]);
    $application = AcademyApplication::factory()->create(['motivation' => $text]);

    foreach ([[EditEnquiry::class, $enquiry], [EditApplication::class, $application]] as [$screen, $record]) {
        Livewire::test($screen, ['record' => $record->id])
            ->assertSeeHtml("First line<br />\n&lt;script&gt;alert(1)&lt;/script&gt;")
            ->assertDontSeeHtml('<script>alert(1)</script>');
    }
});

it('exports the filtered enquiries as a CSV that cannot run formulas', function () {
    Enquiry::factory()->for($this->sms)->create(['name' => '=HYPERLINK("https://bad.example")', 'phone' => '+255766577780', 'message' => "Line one\nLine \"two\""]);
    Enquiry::factory()->for(Company::firstWhere('slug', 'host'))->create(['name' => 'Filtered Out']);

    $page = Livewire::test(ListEnquiries::class)->filterTable('company', $this->sms->id)->callAction('export')
        ->assertFileDownloaded('enquiries-'.now()->format('Y-m-d').'.csv');

    $csv = base64_decode($page->effects['download']['content']);
    $file = fopen('php://memory', 'r+');
    fwrite($file, substr($csv, 3));
    rewind($file);
    [$head, $row] = [fgetcsv($file, escape: ''), fgetcsv($file, escape: '')];

    expect($csv)->not->toContain('Filtered Out')
        ->and(array_combine($head, $row))->toMatchArray([
            'Name' => "'=HYPERLINK(\"https://bad.example\")", 'Phone' => '+255766577780', 'Company' => 'Edora SMS',
            'Message' => "Line one\nLine \"two\"", 'Status' => 'New',
        ]);
});

it('never exports another company\'s enquiries to a company manager', function () {
    $manager = User::factory()->create()->assignRole(Role::CompanyManager);
    $manager->companies()->attach($this->sms);
    Enquiry::factory()->for($this->sms)->create(['name' => 'Own Visitor']);
    Enquiry::factory()->for(Company::firstWhere('slug', 'host'))->create(['name' => 'Other Visitor']);

    $this->actingAs($manager);
    $csv = base64_decode(Livewire::test(ListEnquiries::class)->callAction('export')->effects['download']['content']);

    expect($csv)->toContain('Own Visitor')->not->toContain('Other Visitor');
});

it('moves an application along, exports it and deletes it with its CV', function () {
    Storage::fake('cvs')->put('cv.pdf', '%PDF');
    $application = AcademyApplication::factory()->create(['cv_path' => 'cv.pdf', 'full_name' => 'Neema Paulo']);
    $other = AcademyApplication::factory()->create();

    Livewire::test(EditApplication::class, ['record' => $application->id])
        ->fillForm(['status' => 'shortlisted', 'notes' => 'Good CV'])->call('save')->assertHasNoFormErrors();
    expect($application->refresh()->status)->toBe(ApplicationStatus::Shortlisted);

    $list = Livewire::test(ListApplications::class)->filterTable('status', 'shortlisted')
        ->assertCanSeeTableRecords([$application])->assertCanNotSeeTableRecords([$other]);
    expect(base64_decode($list->callAction('export')->effects['download']['content']))->toContain('Neema Paulo', 'Shortlisted')->not->toContain($other->reference);
    $list->resetTableFilters()->filterTable('program', $other->program_id)->assertCanSeeTableRecords([$other])->assertCanNotSeeTableRecords([$application]);

    Livewire::test(EditApplication::class, ['record' => $application->id])->callAction(DeleteAction::class);
    expect(AcademyApplication::find($application->id))->toBeNull();
    Storage::disk('cvs')->assertMissing('cv.pdf');
});

it('invites staff, who choose their own password', function () {
    Notification::fake();

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'New Manager', 'email' => 'new@example.com', 'role' => 'company_manager'])
        ->fillForm(['companies' => [$this->sms->id]])
        ->call('create')->assertHasNoFormErrors();

    $user = User::firstWhere('email', 'new@example.com');
    expect($user->role())->toBe(Role::CompanyManager)->and($user->companies->pluck('id')->all())->toBe([$this->sms->id]);
    Notification::assertSentTo($user, StaffInvitation::class);

    $link = Invitation::link($user);
    auth()->logout();
    $this->get($link)->assertOk();
    parse_str(parse_url($link, PHP_URL_QUERY), $query);

    Livewire::test(ResetPassword::class, ['email' => $query['email'], 'token' => $query['token']])
        ->fillForm(['password' => 'a-good-password-1', 'passwordConfirmation' => 'a-good-password-1'])
        ->call('resetPassword')->assertHasNoFormErrors();
    expect(Hash::check('a-good-password-1', $user->refresh()->password))->toBeTrue();
});

it('needs a company for a company manager', function () {
    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'x@example.com', 'role' => 'company_manager'])
        ->call('create')->assertHasFormErrors(['companies' => 'required']);
});

it('takes the companies away when a manager gets another role', function () {
    $manager = User::factory()->create()->assignRole(Role::CompanyManager);
    $manager->companies()->attach($this->sms);

    Livewire::test(EditUser::class, ['record' => $manager->id])->fillForm(['role' => 'editor'])->call('save')->assertHasNoFormErrors();

    expect($manager->refresh()->role())->toBe(Role::Editor)->and($manager->companies()->count())->toBe(0);
});

it('does not let a super admin lock themselves out', function () {
    Livewire::test(EditUser::class, ['record' => $this->admin->id])
        ->assertFormFieldDisabled('role')->assertActionHidden(DeleteAction::class)
        ->set('data.role', 'editor')->call('save');

    expect($this->admin->refresh()->role())->toBe(Role::SuperAdmin);
    Livewire::test(ListUsers::class)->assertActionHidden(TestAction::make('delete')->table($this->admin));
});

it('changes contact details and social links everywhere on the site', function () {
    Livewire::test(ManageSettings::class)
        ->assertFormSet(['whatsapp' => '255766577780', 'address' => 'Wajenzi, Dodoma, Tanzania'])
        ->fillForm([
            'whatsapp' => '0683 917 003', 'email' => 'hello@example.com', 'phones' => [['phone' => '0683 917 003']],
            'instagram' => 'https://instagram.com/example', 'footer_text.en' => 'New footer text',
        ])
        ->call('save')->assertHasNoFormErrors();

    $this->get('/contact')->assertSee('https://wa.me/255683917003', false)->assertDontSee('0766 577 780</a>', false)
        ->assertSee('mailto:hello@example.com', false)->assertSee('https://instagram.com/example', false)->assertSee('New footer text');
});

it('rejects wrong settings', function (array $change, string $field) {
    Livewire::test(ManageSettings::class)->fillForm($change)->call('save')->assertHasFormErrors([$field]);

    expect(app(SiteSettings::class)->refresh()->whatsapp)->toBe('255766577780');
})->with([
    [['whatsapp' => '123'], 'whatsapp'],
    [['facebook' => 'javascript:alert(1)'], 'facebook'],
    [['analytics_id' => '"><script>'], 'analytics_id'],
    [['address' => ''], 'address'],
]);

it('logs who changed what, but not visitors\' details', function () {
    $enquiry = Enquiry::factory()->for($this->sms)->create(['name' => 'Private Person']);
    Activity::query()->delete();

    $this->sms->update(['name' => 'Edora SMS 2']);
    $enquiry->update(['notes' => 'Secret note']);
    $enquiry->delete();
    $this->admin->update(['password' => 'new-password-123']);

    $log = Activity::orderBy('id')->get();
    expect($log->pluck('description')->all())->toBe(['updated', 'updated, with new notes', 'deleted'])
        ->and($log->first()->causer->is($this->admin))->toBeTrue()
        ->and($log->first()->attribute_changes->toArray())->toBe(['attributes' => ['name' => 'Edora SMS 2'], 'old' => ['name' => 'Edora SMS']])
        ->and($log->toJson())->not->toContain('Private Person')->not->toContain('Secret note');

    Livewire::test(ListActivities::class)->assertSee('Admin Person')->assertSee('Company: Edora SMS 2')
        ->mountAction(TestAction::make('view')->table($log->first()))->assertSee('Edora SMS 2');
});

it('does not log visitors', function () {
    auth()->logout();
    Activity::query()->delete();
    Enquiry::factory()->for($this->sms)->create();

    expect(Activity::count())->toBe(0);
});

it('counts enquiries and applications on the dashboard', function () {
    $this->travelTo(now()->startOfWeek()->addDays(2)->setTime(12, 0));
    Enquiry::factory()->for($this->sms)->create();
    Enquiry::factory()->for($this->sms)->create(['created_at' => now()->subDay(), 'status' => EnquiryStatus::Won]);
    Enquiry::factory()->for($this->sms)->count(11)->create(['created_at' => now()->subMonth()]);
    AcademyApplication::factory()->create();

    Livewire::test(EnquiriesPerCompany::class)
        ->assertTableColumnStateSet('today_count', 1, $this->sms)
        ->assertTableColumnStateSet('week_count', 2, $this->sms)
        ->assertTableColumnStateSet('waiting_count', 12, $this->sms);
    expect(Livewire::test(LatestEnquiries::class)->instance()->getTableRecords())->toHaveCount(10);
    Livewire::test(ApplicationCounts::class)->assertSeeInOrder(['Today', '1', 'This week', '1', 'Not looked at yet', '1']);
});

it('keeps the admin panel in English when the website is in Kiswahili', function () {
    $this->get('/language/sw');

    $this->get('/admin/companies')->assertSee('Coming soon')->assertSee('lang="en"', false);
});
