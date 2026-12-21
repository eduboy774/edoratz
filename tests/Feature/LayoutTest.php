<?php

use App\Models\Company;
use Database\Seeders\CompanySeeder;
use Database\Seeders\PageSeeder;

beforeEach(fn () => $this->seed([CompanySeeder::class, PageSeeder::class]));

dataset('public pages', [
    '/', '/about', '/companies', '/companies/tonics', '/companies/host', '/companies/sms', '/companies/systems',
    '/companies/cosmetics', '/companies/apartments', '/academy', '/academy/apply', '/contact', '/privacy',
]);

it('shows the header, footer and WhatsApp button on every page', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSee('https://wa.me/255766577780?text=Hello%20Edora%2C%20', false)
        ->assertSee('href="tel:+255766577780"', false)
        ->assertSee('href="tel:+255683917003"', false)
        ->assertSee('Talk to us')
        ->assertSeeInOrder([
            'Edora Tonics', 'Edora Host', 'Edora SMS', 'Edora Systems', 'Edora Academy', 'Edora Cosmetics', 'Edora Apartments',
        ]);
})->with('public pages');

it('redirects the academy company page to the academy page', function () {
    $this->get('/companies/academy')->assertRedirect('/academy');
});

it('returns 404 for an unknown company', function () {
    $this->get('/companies/unknown')->assertNotFound();
});

it('hides an inactive company from the menu and its page', function () {
    Company::firstWhere('slug', 'host')->update(['is_active' => false]);

    $this->get('/')->assertOk()->assertDontSee('Edora Host');
    $this->get('/companies/host')->assertNotFound();
});

it('lists companies in the order set by the admin', function () {
    Company::firstWhere('slug', 'apartments')->update(['sort_order' => 0]);

    $this->get('/')->assertSeeInOrder(['Edora Apartments', 'Edora Tonics']);
});

it('still opens when there are no companies yet', function () {
    Company::query()->delete();

    $this->get('/')->assertOk();
});

it('switches to Kiswahili and keeps it on the next page', function () {
    $this->from('/about')->get('/language/sw')->assertRedirect('/about');

    $this->get('/')
        ->assertSee('<html lang="sw"', false)
        ->assertSee('Ongea nasi')
        ->assertSee('Nyumba za kupanga')
        ->assertSee('Habari%20Edora', false);

    $this->get('/language/en');
    $this->get('/')->assertSee('<html lang="en"', false)->assertSee('Apartments to rent');
});

it('does not accept an unsupported language', function () {
    $this->get('/language/fr')->assertNotFound();
});

it('has the same text keys in English and Kiswahili', function () {
    $keys = fn (string $locale) => array_keys(Arr::dot(require lang_path("{$locale}/site.php")));

    expect($keys('sw'))->toBe($keys('en'));
});
