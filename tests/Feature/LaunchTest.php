<?php

use App\Enums\Role;
use App\Filament\Resources\Enquiries\Pages\ListEnquiries;
use App\Filament\Resources\SitePages\Pages\EditPage;
use App\Filament\Resources\Staff\Pages\EditUser;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\User;
use App\Settings\SiteSettings;
use App\Support\BackupNotifiable;
use Database\Seeders\DatabaseSeeder;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\EditProfile;
use Filament\Auth\Pages\Login;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\Backup\Config\Config;
use Spatie\Backup\Tasks\Backup\BackupJobFactory;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

function settings(array $values): void
{
    app(SiteSettings::class)->fill($values)->save();
}

/** @return array<int, array<string, mixed>> the schema.org items of a page */
function schemaOf(string $html): array
{
    preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $match);

    return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
}

function superAdmin(): User
{
    return User::factory()->create()->assignRole(Role::SuperAdmin);
}

it('gives every page a title, description, address and share image', function (string $path) {
    $html = $this->get($path)->assertOk()->getContent();

    foreach (['og:title', 'og:description', 'og:image', 'og:url'] as $property) {
        expect($html)->toMatch('#<meta property="'.$property.'" content="[^"]+">#');
    }
    expect($html)->toContain('<link rel="canonical" href="'.url($path).'">', asset('share.jpg'))
        ->toMatch('#<meta name="description" content="[^"]+">#');
})->with(['/', '/about', '/companies', '/companies/tonics', '/academy', '/academy/apply', '/contact', '/privacy']);

it('uses the search text and share image an editor set', function (string $key, string $path) {
    Storage::fake('public');
    $page = Page::firstWhere('key', $key);
    $page->update(['meta_title' => ['en' => 'My own title'], 'meta_description' => ['en' => 'My own description']]);
    $page->addMedia(UploadedFile::fake()->image('wide.png', 1600, 900))->withCustomProperties(['alt' => 'The shop'])->toMediaCollection('share');

    $image = $page->getFirstMedia('share');
    expect(getimagesize($image->getPath('share')))->toMatchArray([0 => 1200, 1 => 630, 'mime' => 'image/jpeg']);

    $this->get($path)->assertSee('<title>My own title | Edora Group</title>', false)
        ->assertSee('content="My own description"', false)
        ->assertSee($image->getUrl('share'))->assertSee('content="The shop"', false);
})->with([['home', '/'], ['companies', '/companies'], ['contact', '/contact']]);

it('shares a company with its top photo when it has no share image', function () {
    Storage::fake('public');
    $company = Company::firstWhere('slug', 'tonics');
    $company->addMedia(UploadedFile::fake()->image('hero.png', 1600, 900))->toMediaCollection('hero');

    $this->get('/companies/tonics')->assertSee('og:image" content="'.$company->getFirstMedia('hero')->getUrl('share'), false);
});

it('lets an editor change only the search text of the contact page', function () {
    $this->actingAs(User::factory()->create()->assignRole(Role::Editor));
    $page = Page::firstWhere('key', 'contact');

    Livewire::test(EditPage::class, ['record' => $page->id])
        ->assertFormFieldDoesNotExist('title.en')
        ->fillForm(['meta_title.en' => 'Find us'])
        ->call('save')->assertHasNoFormErrors();

    expect($page->refresh())->meta_title->toBe('Find us')->title->toBe('Contact');
});

it('describes the group, the shop and the company to search engines', function () {
    settings(['email' => 'hello@example.com', 'tiktok' => 'https://www.tiktok.com/@example']);
    Company::firstWhere('slug', 'tonics')->update(['short_description' => ['en' => 'Safe </script><b>text</b>']]);

    [$group, $shop, $company] = schemaOf($this->get('/companies/tonics')->getContent());

    expect($group)->toMatchArray(['@type' => 'Organization', 'name' => 'Edora Group', 'telephone' => '+255766577780', 'email' => 'hello@example.com', 'sameAs' => ['https://www.tiktok.com/@example']])
        ->and($shop['@type'])->toBe('LocalBusiness')
        ->and($shop['address']['streetAddress'])->toBe('Wajenzi, Dodoma, Tanzania')
        ->and($company)->toMatchArray(['name' => 'Edora Tonics', 'description' => 'Safe </script><b>text</b>']);
});

it('leaves out details Edora has not given yet', function () {
    [$group, $shop] = schemaOf($this->get('/')->getContent());

    expect($group)->not->toHaveKeys(['email', 'sameAs'])->and($shop)->not->toHaveKeys(['email', 'hasMap']);
});

it('lists every public page in the sitemap, and nothing hidden', function () {
    Company::firstWhere('slug', 'cosmetics')->update(['is_active' => false]);

    $response = $this->get('/sitemap.xml')->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('xml')
        ->and($response->headers->getCookies())->toBeEmpty();

    $urls = array_map(fn ($url) => (string) $url->loc, iterator_to_array(simplexml_load_string($response->getContent())->url, false));
    expect($urls)->toHaveCount(count(array_unique($urls)))
        ->toContain(url('/about'), url('/companies'), url('/contact'), url('/privacy'), url('/academy'), url('/academy/apply'), url('/companies/sms'))
        ->not->toContain(url('/companies/cosmetics'));

    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }
});

it('points robots to the sitemap and away from the admin panel', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
});

it('counts visits only on the live site', function (string $id, string $script, string $policy) {
    settings(['analytics_id' => $id]);
    $this->get('/')->assertDontSee($script);

    $this->app->detectEnvironment(fn () => 'production');
    $this->get('/')->assertSee($script);
    $this->get('/privacy')->assertSee($policy);
})->with([
    ['G-ABC123XYZ9', 'googletagmanager.com/gtag/js?id=G-ABC123XYZ9', 'Google Analytics'],
    ['edoratz.com', 'plausible.io/js/script.js', 'Plausible'],
]);

it('loads no statistics without an ID', function () {
    $this->app->detectEnvironment(fn () => 'production');

    $this->get('/')->assertDontSee('googletagmanager')->assertDontSee('plausible.io');
    $this->get('/privacy')->assertDontSee('Visitor statistics');
});

it('shows a helpful page for a wrong address, in the visitor\'s language', function () {
    $this->get('/nothing-here')->assertNotFound()->assertSee('We could not find this page')->assertSee('Edora Tonics')->assertSee('noindex');
    $this->withSession(['locale' => 'sw'])->get('/nothing-here')->assertNotFound()->assertSee('Hatukuupata ukurasa huu');
    $this->get('/companies/unknown')->assertNotFound()->assertSee('Edora Tonics');
});

it('can show the error pages without a database', function (string $view) {
    DB::enableQueryLog();

    expect(view($view)->render())->toContain('Edora Group', 'lang="sw"')
        ->and(DB::getQueryLog())->toBeEmpty();
})->with(['errors.500', 'errors.503']);

it('sends security headers, and forces HTTPS on the live site', function () {
    $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy')->assertHeaderMissing('Strict-Transport-Security');

    $this->app->detectEnvironment(fn () => 'production');
    $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
});

it('asks for a code when two-step sign-in is on', function () {
    $app = AppAuthentication::make();
    $user = superAdmin();
    $secret = $app->generateSecret();
    $user->saveAppAuthenticationSecret($secret);

    expect(DB::table('users')->find($user->id)->app_authentication_secret)->not->toContain($secret);

    $login = Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'password'])->call('authenticate');
    $this->assertGuest();

    $login->set('data.multiFactor.app.code', '000000')->call('authenticate');
    $this->assertGuest();

    $login->set('data.multiFactor.app.code', $app->getCurrentCode($user, $secret))->call('authenticate');
    $this->assertAuthenticatedAs($user);
});

it('offers two-step sign-in in the profile but does not require it', function () {
    $this->actingAs(superAdmin())->get('/admin')->assertOk();

    Livewire::test(EditProfile::class)->assertSee('Authenticator app');
});

it('lets a super admin help someone who lost their phone', function () {
    $this->actingAs($admin = superAdmin());
    $staff = User::factory()->create()->assignRole(Role::Editor);

    Livewire::test(EditUser::class, ['record' => $staff->id])->assertActionHidden('resetTwoStep');

    foreach ([$staff, $admin] as $user) {
        $user->saveAppAuthenticationSecret('SECRET');
        $user->saveAppAuthenticationRecoveryCodes(['one']);
    }

    Livewire::test(EditUser::class, ['record' => $admin->id])->assertActionHidden('resetTwoStep');
    Livewire::test(EditUser::class, ['record' => $staff->id])->callAction('resetTwoStep');

    expect($staff->refresh())->getAppAuthenticationSecret()->toBeNull()->getAppAuthenticationRecoveryCodes()->toBeNull()
        ->and(Activity::latest('id')->first()->description)->toBe('two-step sign-in turned off')
        ->and(Activity::all()->toJson())->not->toContain('SECRET');
});

it('deletes only enquiries older than 24 months, and only for a super admin', function () {
    $sms = Company::firstWhere('slug', 'sms');
    $old = Enquiry::factory()->for($sms)->create(['created_at' => now()->subMonths(24)->subDay()]);
    $kept = Enquiry::factory()->for($sms)->create(['created_at' => now()->subMonths(24)->addDay()]);

    $manager = User::factory()->create()->assignRole(Role::CompanyManager);
    $manager->companies()->attach($sms);
    $this->actingAs($manager);
    Livewire::test(ListEnquiries::class)->assertActionHidden('deleteOld');

    $this->actingAs(superAdmin());
    Livewire::test(ListEnquiries::class)->callAction('deleteOld');

    expect(Enquiry::pluck('id')->all())->toBe([$kept->id])
        ->and(Activity::latest('id')->first()->description)->toBe('1 enquiries more than 24 months old');

    Livewire::test(ListEnquiries::class)->assertActionHidden('deleteOld');
});

it('backs up the database, photos and CVs, and keeps 14 days', function () {
    $dir = storage_path('framework/testing/backup-'.getmypid());
    File::ensureDirectoryExists("{$dir}/app/public");
    File::ensureDirectoryExists("{$dir}/app/cvs");
    File::put("{$dir}/app/public/photo.webp", 'photo');
    File::put("{$dir}/app/cvs/cv.pdf", 'cv');
    File::put("{$dir}/db.sqlite", '');
    (new SQLite3("{$dir}/db.sqlite"))->exec('create table kept (id integer); insert into kept values (42);');

    Storage::fake('backups');
    config([
        'database.connections.backup_test' => ['driver' => 'sqlite', 'database' => "{$dir}/db.sqlite"],
        'backup.backup.source.databases' => ['backup_test'],
        'backup.backup.source.files.include' => ["{$dir}/app/public", "{$dir}/app/cvs"],
        'backup.backup.temporary_directory' => "{$dir}/temp",
        'backup.backup.password' => 'secret',
    ]);

    foreach ([15, 13] as $days) {
        $name = 'edoratz/'.now()->subDays($days)->format('Y-m-d-H-i-s').'.zip';
        Storage::disk('backups')->put($name, 'old');
        $old[$days] = $name;
    }

    // The package reads its settings once, at the start. Give it these ones, for the zip's password too.
    app()->instance(Config::class, $config = Config::fromArray(config('backup')));
    BackupJobFactory::createFromConfig($config)->run();
    $this->artisan('backup:clean')->assertSuccessful();

    $files = Storage::disk('backups')->files('edoratz');
    expect($files)->toHaveCount(2)->toContain($old[13])->not->toContain($old[15]);

    $zip = new ZipArchive;
    $zip->open(Storage::disk('backups')->path(collect($files)->first(fn ($file) => $file !== $old[13])));
    $names = collect(range(0, $zip->numFiles - 1))->map(fn ($i) => $zip->getNameIndex($i));
    $read = fn (string $ending) => $zip->getFromName($names->first(fn ($name) => str_ends_with($name, $ending)));

    expect($read('public/photo.webp'))->toBeFalse();
    $zip->setPassword('secret');
    expect($read('public/photo.webp'))->toBe('photo')
        ->and($read('cvs/cv.pdf'))->toBe('cv')
        ->and($read('.sql'))->toContain('42');

    File::deleteDirectory($dir);
});

it('includes the real photo and CV folders, every day, and emails problems to the super admins', function () {
    expect(config('backup.backup.source.files.include'))->toBe([config('filesystems.disks.public.root'), config('filesystems.disks.cvs.root')]);

    $commands = collect(Schedule::events())->mapWithKeys(fn ($event) => [Str::after($event->command, "'artisan' ") => $event->expression]);
    expect($commands['backup:run'])->toBe('0 2 * * *')->and($commands)->toHaveKeys(['backup:clean', 'backup:monitor']);

    $admin = superAdmin();
    expect((new BackupNotifiable)->routeNotificationForMail())->toBe([$admin->email]);
});
