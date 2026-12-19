<?php

use App\Enums\ApplicationStatus;
use App\Models\AcademyApplication;
use App\Models\AcademyProgram;
use App\Models\Company;
use App\Models\Faq;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('cvs');
    $this->seed(DatabaseSeeder::class);
});

function application(array $change = []): array
{
    $change = array_map(fn ($value) => value($value), $change);

    return [
        'program_id' => $change['program_id'] ?? AcademyProgram::factory()->create()->id,
        'full_name' => 'Neema Paulo', 'phone' => '0683 917 003', 'email' => 'neema@example.com', 'gender' => '',
        'region' => 'Dodoma', 'institution' => 'Test College', 'course' => 'Accounting',
        'graduation_year' => (string) now()->year, 'motivation' => 'I want to learn.',
        'cv' => UploadedFile::fake()->createWithContent('my cv.pdf', "%PDF-1.4\n%%EOF"),
        ...$change,
    ];
}

it('lists open and closed programs, with an Apply link only for open ones', function () {
    $open = AcademyProgram::factory()->create(['title' => ['en' => 'Web development'], 'mode' => 'hybrid', 'intake_date' => '2027-02-01']);
    $closed = AcademyProgram::factory()->closed()->create(['title' => ['en' => 'Shop sales'], 'intake_date' => null]);

    $this->get('/academy')->assertOk()
        ->assertSeeInOrder(['Who it is for', 'Web development', 'Open', 'In person and online', '1 February 2027', 'Shop sales', 'Closed', '[TBC]', 'How it works'])
        ->assertSee('/academy/apply?program='.$open->id, false)->assertDontSee('/academy/apply?program='.$closed->id, false);
});

it('explains when there are no programs and offers the enquiry form instead', function () {
    $this->get('/academy')->assertSee('still preparing the list of programs')->assertSee('action="'.route('enquiries.store').'"', false);
    $this->get('/academy/apply')->assertOk()->assertSee('No program is open right now')->assertDontSee('name="cv"', false);
});

it('shows the Academy questions written in the admin', function () {
    Faq::factory()->for(Company::firstWhere('slug', 'academy'))->create(['question' => ['en' => 'Who can apply?']]);

    $this->get('/academy')->assertSee('Who can apply?');
});

it('offers only open programs and preselects the one that was clicked', function () {
    $open = AcademyProgram::factory()->create(['title' => ['en' => 'Web development']]);
    AcademyProgram::factory()->closed()->create(['title' => ['en' => 'Shop sales']]);

    $this->get('/academy/apply?program='.$open->id)->assertSee('Web development')->assertDontSee('Shop sales')
        ->assertSee('<option value="'.$open->id.'" selected', false);
});

it('saves an application with a private CV and shows its reference number', function () {
    $this->post('/academy/apply', application())->assertRedirect('/academy/apply/received');

    $application = AcademyApplication::sole();
    expect($application->status)->toBe(ApplicationStatus::Received)
        ->and($application->reference)->toBe('EA-'.now()->year.'-0001')
        ->and($application->phone)->toBe('+255683917003')
        ->and($application->gender)->toBeNull();

    Storage::disk('cvs')->assertExists($application->cv_path);
    expect(config('filesystems.disks.cvs'))->not->toHaveKeys(['url', 'serve']);

    $this->get('/academy/apply/received')->assertOk()->assertSee($application->reference)->assertSee('Neema Paulo');
});

it('does not show the confirmation to someone who has not applied', function () {
    $this->get('/academy/apply/received')->assertRedirect('/academy');
});

it('rejects wrong input without keeping the CV', function (array $change, string $field) {
    $this->from('/academy/apply')->post('/academy/apply', application($change))
        ->assertRedirect('/academy/apply#apply');

    $this->get('/academy/apply')->assertOk()->assertSee('choose your CV again')
        ->assertSee($field === 'subject_line' ? 'We could not send this' : 'id="'.$field.'-error"', false);
    expect(AcademyApplication::count())->toBe(0)->and(Storage::disk('cvs')->allFiles())->toBe([]);
})->with([
    'no name' => [['full_name' => ''], 'full_name'],
    'foreign phone' => [['phone' => '+1 555 0100'], 'phone'],
    'no email' => [['email' => ''], 'email'],
    'unknown gender' => [['gender' => 'x'], 'gender'],
    'unknown region' => [['region' => 'Nairobi'], 'region'],
    'no institution' => [['institution' => ''], 'institution'],
    'no course' => [['course' => ''], 'course'],
    'year too far ahead' => [['graduation_year' => '2099'], 'graduation_year'],
    'no motivation' => [['motivation' => ''], 'motivation'],
    'no CV' => [['cv' => null], 'cv'],
    // A real file, because Laravel's fake ones report the type from their name
    'CV is not a PDF' => [['cv' => fn () => new UploadedFile(base_path('artisan'), 'cv.pdf', 'application/pdf', null, true)], 'cv'],
    'PDF with another extension' => [['cv' => fn () => UploadedFile::fake()->createWithContent('cv.php', "%PDF-1.4\n%%EOF")], 'cv'],
    'CV over 5 MB' => [['cv' => fn () => UploadedFile::fake()->create('cv.pdf', 5121, 'application/pdf')], 'cv'],
    'spam trap filled in' => [['subject_line' => 'x'], 'subject_line'],
]);

it('refuses a closed program even when the form was edited', function () {
    $closed = AcademyProgram::factory()->closed()->create();

    $this->post('/academy/apply', application(['program_id' => $closed->id]))
        ->assertSessionHasErrors(['program_id' => 'This program is closed. Please choose another one.']);
});

it('takes the next number when two applications arrive together', function () {
    $program = AcademyProgram::factory()->create();
    $clashed = false;
    new AcademyApplication; // starts the model, so its own reference numbering runs before the listener below

    // Another applicant saves the same reference between our choosing it and saving it
    AcademyApplication::creating(function (AcademyApplication $application) use (&$clashed) {
        if (! $clashed) {
            $clashed = true;
            DB::table('academy_applications')->insert([...$application->getAttributes(), 'full_name' => 'Someone else']);
        }
    });

    $this->post('/academy/apply', application(['program_id' => $program->id]))->assertRedirect('/academy/apply/received');

    expect(AcademyApplication::orderBy('id')->pluck('reference', 'full_name')->all())
        ->toBe(['Someone else' => 'EA-'.now()->year.'-0001', 'Neema Paulo' => 'EA-'.now()->year.'-0002']);
});

it('limits applications from one address', function () {
    $program = AcademyProgram::factory()->create();

    foreach (range(1, 20) as $i) {
        $this->post('/academy/apply', application(['program_id' => $program->id]));
    }

    $this->post('/academy/apply', application(['program_id' => $program->id]))->assertSessionHasErrors('form');
    expect(AcademyApplication::count())->toBe(20)->and(Storage::disk('cvs')->allFiles())->toHaveCount(20);
});
