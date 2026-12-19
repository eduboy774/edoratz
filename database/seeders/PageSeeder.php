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
                    'en' => 'One group, many ways to power your life',
                    'sw' => 'Kundi moja, njia nyingi za kuboresha maisha yako',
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
                'body' => ['en' => '<p>[TBC]</p>', 'sw' => '<p>[TBC]</p>'],
            ],
        ];
    }
}
