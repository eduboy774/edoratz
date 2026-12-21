<?php

use App\Enums\EnquiryStatus;
use App\Enums\Role;
use App\Http\Requests\EnquiryRequest;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\User;
use App\Notifications\NewEnquiry;
use App\Support\Phone;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->seed(DatabaseSeeder::class);
    $this->sms = Company::firstWhere('slug', 'sms');
    $this->bundles = $this->sms->services()->where('is_active', true)->first();
    $this->valid = [
        'name' => 'Asha Juma', 'phone' => '0766 577 780', 'email' => 'asha@example.com',
        'company_id' => $this->sms->id, 'service_id' => $this->bundles->id, 'message' => 'How much is a bundle?',
    ];
});

it('shows the form on the home, contact and company pages with the company already chosen', function () {
    $this->get('/')->assertSee('action="'.route('enquiries.store').'"', false);
    $this->get('/contact')->assertSee('action="'.route('enquiries.store').'"', false);
    $this->get('/companies/sms')
        ->assertSeeInOrder(['value="'.$this->sms->id.'"', 'selected', '>Edora SMS<'], false)
        ->assertSee($this->bundles->title)->assertDontSee('Sender ID');
});

it('saves an enquiry as New and offers WhatsApp with the company and service', function () {
    $this->from('/companies/sms')->post('/enquiries', $this->valid)->assertRedirect('/contact/thanks');

    $enquiry = Enquiry::sole();
    expect($enquiry->status)->toBe(EnquiryStatus::New)
        ->and($enquiry->phone)->toBe('+255766577780')
        ->and($enquiry->source_page)->toBe('/companies/sms')
        ->and($enquiry->ip)->toBe('127.0.0.1')
        ->and($enquiry->service_id)->toBe($this->bundles->id);

    $about = rawurlencode('Edora SMS - '.$this->bundles->title);
    $this->get('/contact/thanks')->assertOk()->assertSee('Continue on WhatsApp')
        ->assertSee('https://wa.me/255766577780?text=Hello%20Edora%2C%20I%20am%20Asha%20Juma', false)
        ->assertSee($about, false)->assertSee('How%20much%20is%20a%20bundle%3F', false);
});

it('does not show the thank-you page to someone who has not sent anything', function () {
    $this->get('/contact/thanks')->assertRedirect('/contact');
});

it('rejects wrong input and returns to the form with the text kept', function (array $change, string $field) {
    $this->from('/contact')->post('/enquiries', [...$this->valid, ...$change])
        ->assertRedirect('/contact#enquiry');

    $this->get('/contact')->assertOk()->assertSee('role="alert"', false)
        ->assertSee($field === 'subject_line' ? 'We could not send this' : 'id="'.$field.'-error"', false)
        ->assertSee($field === 'phone' ? 'Asha Juma' : '0766 577 780');
    expect(Enquiry::count())->toBe(0);
})->with([
    'no name' => [['name' => ''], 'name'],
    'name as a list' => [['name' => ['x']], 'name'],
    'no phone' => [['phone' => ''], 'phone'],
    'foreign phone' => [['phone' => '+254712345678'], 'phone'],
    'bad email' => [['email' => 'asha@'], 'email'],
    'no company' => [['company_id' => ''], 'company_id'],
    'company as a list' => [['company_id' => ['1']], 'company_id'],
    'unknown company' => [['company_id' => 999], 'company_id'],
    'no message' => [['message' => ' '], 'message'],
    'long message' => [['message' => str_repeat('a', 2001)], 'message'],
    'spam trap filled in' => [['subject_line' => 'Buy now'], 'subject_line'],
]);

it('rejects hidden companies and services of another company', function () {
    $host = Company::firstWhere('slug', 'host');

    $this->post('/enquiries', [...$this->valid, 'company_id' => $host->id])->assertSessionHasErrors('service_id');

    $host->update(['is_active' => false]);
    $this->post('/enquiries', [...$this->valid, 'company_id' => $host->id, 'service_id' => ''])->assertSessionHasErrors('company_id');
    expect(Enquiry::count())->toBe(0);
});

it('accepts email and service left empty', function () {
    $this->post('/enquiries', [...$this->valid, 'email' => '', 'service_id' => ''])->assertRedirect('/contact/thanks');

    $this->get('/contact/thanks')->assertSee(rawurlencode('about Edora SMS.'), false);
});

it('stops the sixth enquiry in an hour from one address, and mistakes do not count', function () {
    foreach (range(1, 6) as $i) {
        $this->post('/enquiries', [...$this->valid, 'phone' => 'wrong']);
    }
    foreach (range(1, 5) as $i) {
        $this->post('/enquiries', $this->valid)->assertRedirect('/contact/thanks');
    }

    $this->from('/contact')->post('/enquiries', $this->valid)->assertRedirect('/contact#enquiry')->assertSessionHasErrors('form');
    expect(Enquiry::count())->toBe(5);

    $this->travel(61)->minutes();
    $this->post('/enquiries', $this->valid)->assertRedirect('/contact/thanks');
});

it('emails super admins and the managers of that company only', function () {
    $admin = User::factory()->create()->assignRole(Role::SuperAdmin);
    $editor = User::factory()->create()->assignRole(Role::Editor);
    $manager = User::factory()->create()->assignRole(Role::CompanyManager);
    $other = User::factory()->create()->assignRole(Role::CompanyManager);
    $this->sms->managers()->attach($manager);
    Company::firstWhere('slug', 'host')->managers()->attach($other);

    $this->post('/enquiries', [...$this->valid, 'message' => '<a href="https://bad.example">click</a>']);

    Notification::assertSentTo([$admin, $manager], NewEnquiry::class);
    Notification::assertNotSentTo([$editor, $other], NewEnquiry::class);

    $notification = new NewEnquiry(Enquiry::sole());
    expect($notification)->toBeInstanceOf(ShouldQueue::class)
        ->and($notification->toMail($admin)->subject)->toBe('New enquiry for Edora SMS')
        ->and((string) $notification->toMail($admin)->render())
        ->toContain('Asha Juma', 'https://wa.me/255766577780', '&lt;a href=')->not->toContain('<a href="https://bad.example"');
});

it('still thanks the visitor when the email cannot be sent', function () {
    Notification::shouldReceive('locale')->andThrow(new RuntimeException('Mail is down'));

    $this->post('/enquiries', $this->valid)->assertRedirect('/contact/thanks');
    expect(Enquiry::count())->toBe(1);
});

it('has a short "Notify me" form for a company that is coming soon', function () {
    $this->sms->update(['is_coming_soon' => true]);

    $this->get('/companies/sms')->assertSee('Tell me when it opens')->assertDontSee('name="message"', false);
    $this->from('/companies/sms')->post('/enquiries', ['name' => 'Asha', 'phone' => '+255683917003', 'company_id' => $this->sms->id])
        ->assertRedirect('/contact/thanks');

    expect(Enquiry::sole()->message)->toBe('Please tell me when Edora SMS opens.');
    $this->get('/contact/thanks')->assertSee('we will tell you when Edora SMS opens');
});

it('shows the form and its errors in Kiswahili', function () {
    $this->get('/language/sw');
    $this->from('/contact')->post('/enquiries', [...$this->valid, 'name' => '', 'phone' => '123']);

    $this->get('/contact')->assertSee('Tuma ujumbe')->assertSee('Tafadhali jaza jina.')
        ->assertSee('Andika namba ya simu ya mkononi ya Tanzania');
});

it('gives the text back when the page was open too long', function () {
    // Laravel skips the CSRF check in tests, so this raises the same error from inside the form request
    $this->app->bind(EnquiryRequest::class, fn () => throw new TokenMismatchException);

    $this->from('/contact')->post('/enquiries', $this->valid)->assertRedirect('/contact#enquiry');
    $this->get('/contact')->assertSee('The page was open for a long time')->assertSee('Asha Juma');
});

it('reads every usual way of writing a Tanzanian mobile number', function (string $phone, ?string $expected) {
    expect(Phone::normalize($phone))->toBe($expected);
})->with([
    ['0766577780', '+255766577780'],
    ['0683-917-003', '+255683917003'],
    ['255 766 577 780', '+255766577780'],
    ['+255 (766) 577780', '+255766577780'],
    ['766577780', null],
    ['07665777801', null],
    ['0222123456', null],
    ["0766577780\nx", null],
]);
