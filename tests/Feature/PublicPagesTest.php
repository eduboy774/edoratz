<?php

use App\Models\Company;
use App\Models\CompanyPoint;
use App\Models\Faq;
use App\Models\Page;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => $this->seed(DatabaseSeeder::class));

it('shows every home page section in order', function () {
    $this->get('/')->assertSeeInOrder([
        'power your life', 'Built in Tanzania', 'Seven companies, one promise', 'From graduate to professional', 'Talk to the Edora team',
    ])->assertSee('<span class="text-amber">power your life</span>', false);
});

it('counts only visible companies in the home page heading, in both languages', function () {
    Company::firstWhere('slug', 'host')->update(['is_active' => false]);

    $this->get('/')->assertSee('Six companies, one promise');
    $this->get('/language/sw');
    $this->get('/')->assertSee('Kampuni sita, ahadi moja');
});

it('shows each company card with its tagline, description and link', function () {
    $response = $this->get('/companies')->assertOk();

    Company::all()->each(fn (Company $company) => $response
        ->assertSee($company->tagline)->assertSee($company->short_description)->assertSee('href="'.$company->url.'"', false));
});

it('shows confirmed services and hides unconfirmed ones', function () {
    $this->get('/companies/host')->assertSee('Website hosting')->assertDontSee('Domain registration')->assertDontSee('[TBC] hosting');
    $this->get('/companies/cosmetics')->assertSee('We are still preparing the list')->assertDontSee('Skin care');
});

it('names the company in its WhatsApp message and uses its own number when set', function () {
    $this->get('/companies/sms')->assertSee('https://wa.me/255766577780?text=Hello%20Edora%2C%20I%20am%20contacting%20Edora%20SMS.%20', false);

    Company::firstWhere('slug', 'sms')->update(['whatsapp_number' => '255683917003']);
    $this->get('/companies/sms')->assertSee('https://wa.me/255683917003?text=Hello%20Edora%2C%20I%20am', false);
});

it('shows points, questions and photos only when a company has them', function () {
    $this->get('/companies/tonics')->assertDontSee('Why choose Edora Tonics')->assertDontSee('Common questions')->assertDontSee('>Photos<', false);

    Storage::fake('public');
    $company = Company::firstWhere('slug', 'tonics');
    CompanyPoint::factory()->for($company)->create(['title' => ['en' => 'Tested before sale']]);
    Faq::factory()->for($company)->create(['question' => ['en' => 'Do you deliver?']]);
    $photo = $company->addMedia(UploadedFile::fake()->image('shop.jpg', 1600, 1200))
        ->withCustomProperties(['alt' => 'Our shop in Wajenzi'])->toMediaCollection('photos');

    $this->get('/companies/tonics')
        ->assertSee('Why choose Edora Tonics')->assertSee('Tested before sale')
        ->assertSee('Do you deliver?')->assertSee('alt="Our shop in Wajenzi"', false);

    expect($photo->getUrl('thumb'))->toEndWith('.webp');
    Storage::disk('public')->assertExists($photo->getPathRelativeToRoot('thumb'));
});

it('shows a notice instead of services for a company that is coming soon', function () {
    Company::firstWhere('slug', 'apartments')->update(['is_coming_soon' => true]);

    $this->get('/companies/apartments')->assertSee('is not open yet')->assertDontSee('What we offer');
    $this->get('/companies')->assertSee('Coming soon');
});

it('shows contact details, a map and group questions on the contact page', function () {
    Faq::factory()->forGroup()->create(['question' => ['en' => 'Where is the shop?']]);
    Faq::factory()->create(['question' => ['en' => 'A company question?']]);

    $this->get('/contact')->assertSee('tel:+255766577780', false)->assertSee('tel:+255683917003', false)
        ->assertSee('Wajenzi, Dodoma, Tanzania')->assertSee('output=embed', false)
        ->assertSee('Where is the shop?')->assertDontSee('A company question?');
});

it('shows the story, mission, vision and values on the About page', function () {
    $this->get('/about')->assertSeeInOrder(['Our story', 'Our mission', 'Our vision', 'Our values', 'How the companies fit together']);
});

it('removes scripts from text written in the admin', function () {
    Page::firstWhere('key', 'about')->update([
        'title' => ['en' => '<b>About</b> *us*'],
        'body' => ['en' => '<p onclick="steal()">Safe text</p><script>steal()</script>'],
    ]);

    $this->get('/about')->assertSee('Safe text')->assertDontSee('steal()', false)
        ->assertSee('&lt;b&gt;About&lt;/b&gt; <span class="text-amber">us</span>', false);
});

it('uses the edited page title and description for search engines', function () {
    Company::firstWhere('slug', 'host')->update(['meta_title' => ['en' => 'Hosting in Tanzania'], 'meta_description' => ['en' => 'Fast hosting']]);

    $this->get('/companies/host')->assertSee('<title>Hosting in Tanzania | Edora Group</title>', false)
        ->assertSee('<meta name="description" content="Fast hosting">', false);
});
