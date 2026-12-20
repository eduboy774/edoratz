<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.whatsapp', '255766577780');
        $this->migrator->add('site.phones', ['0766 577 780', '0683 917 003']);
        $this->migrator->add('site.email', null); // waiting for Edora to confirm the official address (SRS section 12.2)
        $this->migrator->add('site.address', 'Wajenzi, Dodoma, Tanzania');
        $this->migrator->add('site.map_url', null);
        $this->migrator->add('site.tiktok', null);
        $this->migrator->add('site.instagram', null);
        $this->migrator->add('site.facebook', null);
        $this->migrator->add('site.footer_text', ['en' => null, 'sw' => null]);
        $this->migrator->add('site.seo_description', ['en' => null, 'sw' => null]);
        $this->migrator->add('site.analytics_id', null);
    }

    public function down(): void
    {
        foreach ([
            'whatsapp', 'phones', 'email', 'address', 'map_url', 'tiktok', 'instagram', 'facebook', 'footer_text',
            'seo_description', 'analytics_id',
        ] as $name) {
            $this->migrator->deleteIfExists("site.{$name}");
        }
    }
};
