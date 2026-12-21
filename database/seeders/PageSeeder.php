<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/** Starting text for the pages an editor can change (SRS section 5). */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $key => $page) {
            Page::firstOrCreate(['key' => $key], $page);
        }
    }

    private function pages(): array
    {
        return [
            'home' => [
                'title' => [
                    // Words between stars are shown in amber.
                    'en' => 'One group, many ways to *power your life*',
                    'sw' => 'Kundi moja, njia nyingi za *kuboresha maisha yako*',
                ],
                'body' => [
                    'en' => '<p>Edora brings together electronics, technology services, training, beauty and living spaces under one trusted name. From the charger in your pocket to the system that runs your business.</p>',
                    'sw' => '<p>Edora inaleta pamoja vifaa vya elektroniki, huduma za teknolojia, mafunzo, urembo na makazi chini ya jina moja linaloaminika. Kuanzia chaja iliyo mfukoni mwako hadi mfumo unaoendesha biashara yako.</p>',
                ],
            ],
            'about' => [
                'title' => ['en' => 'About Edora Group', 'sw' => 'Kuhusu Edora Group'],
                'body' => [
                    'en' => <<<'HTML'
                        <h2>Our story</h2>
                        <p>Edora started with phone accessories in Wajenzi, Dodoma, and is growing into a group of companies that each serve one need well.</p>
                        <h2>Our mission</h2>
                        <p>[TBC]</p>
                        <h2>Our vision</h2>
                        <p>[TBC]</p>
                        <h2>Our values</h2>
                        <ul>
                        <li><strong>Quality:</strong> genuine products and honest advice.</li>
                        <li><strong>Technology:</strong> tools that help businesses grow.</li>
                        <li><strong>Opportunity:</strong> a first step for young talent.</li>
                        </ul>
                        HTML,
                    'sw' => <<<'HTML'
                        <h2>Historia yetu</h2>
                        <p>Edora ilianza na vifaa vya simu Wajenzi, Dodoma, na inakua kuwa kundi la kampuni ambazo kila moja inahudumia hitaji moja vizuri.</p>
                        <h2>Dhamira yetu</h2>
                        <p>[TBC]</p>
                        <h2>Maono yetu</h2>
                        <p>[TBC]</p>
                        <h2>Maadili yetu</h2>
                        <ul>
                        <li><strong>Ubora:</strong> bidhaa halisi na ushauri wa kweli.</li>
                        <li><strong>Teknolojia:</strong> zana zinazosaidia biashara kukua.</li>
                        <li><strong>Fursa:</strong> hatua ya kwanza kwa vijana wenye vipaji.</li>
                        </ul>
                        HTML,
                ],
            ],
            'privacy' => [
                'title' => ['en' => 'Privacy policy', 'sw' => 'Sera ya faragha'],
                // Draft from the SRS (FR-10, FR-15, NF-06). Edora must approve it before launch.
                'body' => [
                    'en' => <<<'HTML'
                        <p>This page explains what happens to the information you send through our forms.</p>
                        <h2>What we collect</h2>
                        <ul>
                        <li><strong>Enquiries:</strong> your name, phone number, email if you give it, the company and service you ask about, and your message.</li>
                        <li><strong>Edora Academy applications:</strong> your name, contact details, region, education, motivation, CV, and gender if you choose to give it.</li>
                        <li><strong>Spam protection:</strong> the internet address (IP) an enquiry was sent from.</li>
                        </ul>
                        <h2>How we use it</h2>
                        <p>We use it to answer your enquiry or to review your application. Only Edora staff who handle enquiries or applications can see it.</p>
                        <h2>How we store it</h2>
                        <p>CVs are kept in private storage and cannot be opened from a public link. We may delete enquiries that are more than 24 months old.</p>
                        <h2>WhatsApp</h2>
                        <p>If you continue on WhatsApp, WhatsApp’s own privacy policy also applies to that chat.</p>
                        <h2>Your choices</h2>
                        <p>To see, correct or delete your information, call or message us on one of the numbers on our contact page.</p>
                        HTML,
                    'sw' => <<<'HTML'
                        <p>Ukurasa huu unaeleza kinachofanyika na taarifa unazotuma kupitia fomu zetu.</p>
                        <h2>Taarifa tunazokusanya</h2>
                        <ul>
                        <li><strong>Maulizo:</strong> jina lako, namba ya simu, barua pepe ukiitoa, kampuni na huduma unayoulizia, na ujumbe wako.</li>
                        <li><strong>Maombi ya Edora Academy:</strong> jina lako, mawasiliano, mkoa, elimu, sababu ya kuomba, CV, na jinsia ukichagua kuitoa.</li>
                        <li><strong>Kuzuia spam:</strong> anwani ya mtandao (IP) ulikotumwa ujumbe.</li>
                        </ul>
                        <h2>Jinsi tunavyozitumia</h2>
                        <p>Tunazitumia kujibu ulizo lako au kupitia ombi lako. Ni wafanyakazi wa Edora wanaoshughulikia maulizo au maombi pekee wanaoweza kuziona.</p>
                        <h2>Jinsi tunavyozihifadhi</h2>
                        <p>CV huhifadhiwa sehemu ya faragha na haziwezi kufunguliwa kwa kiungo cha umma. Tunaweza kufuta maulizo yenye zaidi ya miezi 24.</p>
                        <h2>WhatsApp</h2>
                        <p>Ukiendelea kwa WhatsApp, sera ya faragha ya WhatsApp pia inahusika na mazungumzo hayo.</p>
                        <h2>Haki zako</h2>
                        <p>Kuona, kurekebisha au kufuta taarifa zako, tupigie au tutumie ujumbe kwa namba zilizo kwenye ukurasa wa mawasiliano.</p>
                        HTML,
                ],
            ],
            // Only the search engine text and share image of these two are edited here (FR-20)
            'companies' => [
                'title' => ['en' => 'Our companies', 'sw' => 'Kampuni zetu'],
            ],
            'contact' => [
                'title' => ['en' => 'Contact', 'sw' => 'Mawasiliano'],
            ],
        ];
    }
}
