<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

/**
 * The seven companies and their starting services (SRS section 5).
 *
 * Services marked [TBC] are hidden until Edora confirms them.
 * Longer descriptions, "why choose us" points, photos and FAQs are left for the admin panel.
 */
class CompanySeeder extends Seeder
{
    private const CYAN = '#22D3EE';

    private const AMBER = '#F5A623';

    public function run(): void
    {
        foreach ($this->companies() as $order => $data) {
            $services = $data['services'];
            unset($data['services']);

            $company = Company::firstOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'sort_order' => $order + 1],
            );

            if (! $company->wasRecentlyCreated) {
                continue;
            }

            foreach ($services as $index => $service) {
                $company->services()->create([
                    'title' => ['en' => $service[0], 'sw' => $service[1]],
                    'description' => isset($service[2]) ? ['en' => $service[2], 'sw' => $service[3]] : null,
                    'sort_order' => $index + 1,
                    'is_active' => ! str_contains($service[0], '[TBC]'),
                ]);
            }
        }
    }

    /** Each service is [English title, Kiswahili title, English description?, Kiswahili description?]. */
    private function companies(): array
    {
        return [
            [
                'name' => 'Edora Tonics',
                'slug' => 'tonics',
                'icon' => 'lucide-smartphone',
                'accent_color' => self::CYAN,
                'tagline' => ['en' => 'Electronics, phones and computers', 'sw' => 'Vifaa vya elektroniki, simu na kompyuta'],
                'short_description' => [
                    'en' => 'Phones, computers, phone and computer accessories: chargers, cables, earbuds, headphones, power banks, storage and more. Shop in Wajenzi, Dodoma.',
                    'sw' => 'Simu, kompyuta na vifaa vyake: chaja, nyaya, earbuds, headphones, power bank, vifaa vya kuhifadhi data na zaidi. Duka liko Wajenzi, Dodoma.',
                ],
                'cta_label' => ['en' => 'Ask availability on WhatsApp', 'sw' => 'Uliza upatikanaji kwa WhatsApp'],
                'services' => [
                    ['Phones', 'Simu'],
                    ['Computers and laptops', 'Kompyuta na laptop'],
                    [
                        'Phone accessories', 'Vifaa vya simu',
                        'Chargers, cables, earbuds, headphones, power banks and cases.',
                        'Chaja, nyaya, earbuds, headphones, power bank na makava.',
                    ],
                    [
                        'Computer accessories', 'Vifaa vya kompyuta',
                        'Storage, mice and keyboards.',
                        'Vifaa vya kuhifadhi data, mouse na kibodi.',
                    ],
                ],
            ],
            [
                'name' => 'Edora Host',
                'slug' => 'host',
                'icon' => 'lucide-server',
                'accent_color' => self::AMBER,
                'tagline' => ['en' => 'Web and app hosting', 'sw' => 'Hosting ya tovuti na programu'],
                'short_description' => [
                    'en' => 'Hosting for websites and applications, so Tanzanian businesses can get online and stay online.',
                    'sw' => 'Hosting ya tovuti na programu, ili biashara za Tanzania ziingie mtandaoni na zibaki mtandaoni.',
                ],
                'cta_label' => ['en' => 'Get hosting', 'sw' => 'Pata hosting'],
                'services' => [
                    ['Website hosting', 'Hosting ya tovuti'],
                    ['App hosting', 'Hosting ya programu'],
                    ['Domain registration [TBC]', 'Usajili wa domain [TBC]'],
                    ['Business email [TBC]', 'Barua pepe ya biashara [TBC]'],
                ],
            ],
            [
                'name' => 'Edora SMS',
                'slug' => 'sms',
                'icon' => 'lucide-message-square-text',
                'accent_color' => self::CYAN,
                'tagline' => ['en' => 'Bulk SMS for businesses', 'sw' => 'SMS kwa wingi kwa biashara'],
                'short_description' => [
                    'en' => 'Reach your customers by SMS: promotions, reminders, alerts and notifications sent in bulk.',
                    'sw' => 'Wafikie wateja wako kwa SMS: matangazo, vikumbusho, tahadhari na taarifa zinazotumwa kwa wingi.',
                ],
                'cta_label' => ['en' => 'Buy SMS', 'sw' => 'Nunua SMS'],
                'services' => [
                    ['Bulk SMS bundles', 'Vifurushi vya SMS kwa wingi'],
                    ['Sender ID registration [TBC]', 'Usajili wa Sender ID [TBC]'],
                    ['SMS API for developers [TBC]', 'SMS API kwa watengenezaji wa programu [TBC]'],
                ],
            ],
            [
                'name' => 'Edora Systems',
                'slug' => 'systems',
                'icon' => 'lucide-code-xml',
                'accent_color' => self::AMBER,
                'tagline' => ['en' => 'Software and system development', 'sw' => 'Utengenezaji wa programu na mifumo'],
                'short_description' => [
                    'en' => 'Custom systems, websites and apps built for your business: sales, stock, records and more.',
                    'sw' => 'Mifumo, tovuti na programu zinazotengenezwa kwa ajili ya biashara yako: mauzo, stoku, kumbukumbu na zaidi.',
                ],
                'cta_label' => ['en' => 'Start a project', 'sw' => 'Anza mradi'],
                'services' => [
                    ['Custom business systems', 'Mifumo ya biashara', 'Sales, stock and records.', 'Mauzo, stoku na kumbukumbu.'],
                    ['Websites', 'Tovuti'],
                    ['Mobile apps', 'Programu za simu'],
                    ['System maintenance', 'Matengenezo ya mifumo'],
                ],
            ],
            [
                'name' => 'Edora Academy',
                'slug' => 'academy',
                'icon' => 'lucide-graduation-cap',
                'accent_color' => self::CYAN,
                'tagline' => ['en' => 'Training and internships', 'sw' => 'Mafunzo na internship'],
                'short_description' => [
                    'en' => 'Practical training and internship opportunities for graduates with no work experience yet.',
                    'sw' => 'Mafunzo kwa vitendo na nafasi za internship kwa wahitimu ambao bado hawana uzoefu wa kazi.',
                ],
                'cta_label' => ['en' => 'Apply now', 'sw' => 'Omba sasa'],
                'services' => [
                    ['Practical training', 'Mafunzo kwa vitendo'],
                    ['Internships for graduates with no experience', 'Internship kwa wahitimu wasio na uzoefu'],
                    ['First work experience', 'Uzoefu wa kwanza wa kazi'],
                ],
            ],
            [
                'name' => 'Edora Cosmetics',
                'slug' => 'cosmetics',
                'icon' => 'lucide-spray-can',
                'accent_color' => self::CYAN,
                'tagline' => ['en' => 'Beauty and personal care', 'sw' => 'Urembo na utunzaji wa mwili'],
                'short_description' => [
                    'en' => 'Beauty and personal care products chosen for everyday use.',
                    'sw' => 'Bidhaa za urembo na utunzaji wa mwili zilizochaguliwa kwa matumizi ya kila siku.',
                ],
                'cta_label' => ['en' => 'Ask about products', 'sw' => 'Uliza kuhusu bidhaa'],
                'services' => [
                    ['Skin care, hair care and personal care products [TBC]', 'Bidhaa za ngozi, nywele na utunzaji wa mwili [TBC]'],
                ],
            ],
            [
                'name' => 'Edora Apartments',
                'slug' => 'apartments',
                'icon' => 'lucide-building-2',
                'accent_color' => self::AMBER,
                'tagline' => ['en' => 'Apartments to rent', 'sw' => 'Nyumba za kupanga'],
                'short_description' => [
                    'en' => 'Comfortable, well-kept apartments. Ask about availability and booking.',
                    'sw' => 'Nyumba nzuri zinazotunzwa vizuri. Uliza kuhusu upatikanaji na jinsi ya kupanga.',
                ],
                'cta_label' => ['en' => 'Check availability', 'sw' => 'Angalia upatikanaji'],
                'services' => [
                    ['Apartments to rent', 'Nyumba za kupanga'],
                    ['Short stays [TBC]', 'Kukaa kwa muda mfupi [TBC]'],
                ],
            ],
        ];
    }
}
