<?php

namespace App\Filament\Pages;

use App\Enums\Role;
use App\Filament\Support\Translated;
use App\Rules\TanzanianPhone;
use App\Settings\SiteSettings;
use App\Support\Phone;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

/**
 * AD-09
 *
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static ?string $title = 'Settings';

    protected static ?string $slug = 'settings';

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static string|BackedEnum|null $navigationIcon = 'lucide-settings';

    protected static ?int $navigationSort = 2;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(Role::SuperAdmin) ?? false;
    }

    public function mount(SiteSettings $settings): void
    {
        $this->form->fill($settings->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Contact')->columns(2)->schema([
                TextInput::make('whatsapp')->label('WhatsApp number')->tel()->required()->rule(new TanzanianPhone)
                    ->helperText('Used by the WhatsApp buttons on every page.'),
                TextInput::make('email')->email()->maxLength(255)->helperText('Shown as [TBC] when empty.'),
                Repeater::make('phones')->label('Phone numbers on the website')->minItems(1)->maxItems(4)
                    ->simple(TextInput::make('phone')->tel()->required()->rule(new TanzanianPhone))
                    ->addActionLabel('Add a number'),
                TextInput::make('address')->required()->maxLength(200)->helperText('Also sets the place on the map.'),
                TextInput::make('map_url')->label('Google Maps link')->rule('url:https')->maxLength(500)
                    ->helperText('Optional. The exact place of the shop, for the "Open in Google Maps" link.')->columnSpanFull(),
            ]),
            Section::make('Social media')->description('Empty ones are not shown.')->columns(3)->schema([
                TextInput::make('tiktok')->label('TikTok link')->rule('url:https')->maxLength(255),
                TextInput::make('instagram')->label('Instagram link')->rule('url:https')->maxLength(255),
                TextInput::make('facebook')->label('Facebook link')->rule('url:https')->maxLength(255),
            ]),
            Section::make('Text')->schema([
                Translated::tabs(fn (string $locale) => [
                    Textarea::make("footer_text.{$locale}")->label('Footer text')->maxLength(300)->rows(2)
                        ->helperText('Leave empty to use the standard text.'),
                    Textarea::make("seo_description.{$locale}")->label('Search engine description')->maxLength(160)->rows(2)
                        ->helperText('For pages that do not have their own.'),
                ]),
            ]),
            Section::make('Visitor statistics')->schema([
                TextInput::make('analytics_id')->label('Google Analytics or Plausible ID')->maxLength(100)
                    ->regex('/^(G-[A-Z0-9]+|([a-z0-9-]+\.)+[a-z]{2,})$/')
                    ->validationMessages(['regex' => 'Enter a Google Analytics ID such as G-XXXXXXXXXX, or the domain you added to Plausible.'])
                    ->helperText('Google Analytics: the ID that starts with G-. Plausible: the domain, for example edoratz.com. Counts visits on the live website only.'),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Save')->submit('save')->keyBindings(['mod+s'])])]),
        ]);
    }

    public function save(SiteSettings $settings): void
    {
        abort_unless(static::canAccess(), 403);

        $old = $settings->toArray();
        $data = $this->form->getState();
        $data['whatsapp'] = ltrim((string) Phone::normalize($data['whatsapp']), '+');
        $data['phones'] = array_values($data['phones']);

        $settings->fill($data)->save();

        $changed = array_filter($data, fn ($value, $key) => $value !== $old[$key], ARRAY_FILTER_USE_BOTH);

        if ($changed) {
            activity()->event('updated')
                ->withChanges(['attributes' => $changed, 'old' => array_intersect_key($old, $changed)])
                ->log('updated');
        }

        Notification::make()->success()->title('Saved')->send();
    }
}
