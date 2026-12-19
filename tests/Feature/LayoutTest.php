<?php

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
        ->assertSeeInOrder(collect(config('edora.companies'))->pluck('name')->all());
})->with('public pages');

it('redirects the academy company page to the academy page', function () {
    $this->get('/companies/academy')->assertRedirect('/academy');
});

it('returns 404 for an unknown company', function () {
    $this->get('/companies/unknown')->assertNotFound();
});

it('switches to Kiswahili and keeps it on the next page', function () {
    $this->from('/about')->get('/language/sw')->assertRedirect('/about');

    $this->get('/')
        ->assertSee('<html lang="sw"', false)
        ->assertSee('Ongea nasi')
        ->assertSee('Habari%20Edora', false);

    $this->get('/language/en');
    $this->get('/')->assertSee('<html lang="en"', false);
});

it('does not accept an unsupported language', function () {
    $this->get('/language/fr')->assertNotFound();
});

it('has the same text keys in English and Kiswahili', function () {
    $keys = fn (string $locale) => array_keys(Arr::dot(require lang_path("{$locale}/site.php")));

    expect($keys('sw'))->toBe($keys('en'));
});

it('sends guests from the admin panel to the sign-in page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->get('/admin/login')->assertOk();
});
