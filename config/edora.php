<?php

/*
| Group details used by the header, footer and WhatsApp links.
|
| Temporary home: Phase 2 moves the companies to the database and
| Phase 6 moves the contact details to the admin settings screen (FR-19).
*/

return [

    // Interface languages (FR-09). The first one is the default.
    'locales' => [
        'en' => 'English',
        'sw' => 'Kiswahili',
    ],

    // International format, digits only, as wa.me expects.
    'whatsapp' => '255766577780',

    // Display format => tel: link
    'phones' => [
        '0766 577 780' => '+255766577780',
        '0683 917 003' => '+255683917003',
    ],

    'address' => 'Wajenzi, Dodoma, Tanzania',

    // slug => brand name and Lucide icon, in menu order.
    // Taglines are in lang/{locale}/site.php under "companies".
    'companies' => [
        'tonics' => ['name' => 'Edora Tonics', 'icon' => 'lucide-smartphone'],
        'host' => ['name' => 'Edora Host', 'icon' => 'lucide-server'],
        'sms' => ['name' => 'Edora SMS', 'icon' => 'lucide-message-square-text'],
        'systems' => ['name' => 'Edora Systems', 'icon' => 'lucide-code-xml'],
        'academy' => ['name' => 'Edora Academy', 'icon' => 'lucide-graduation-cap'],
        'cosmetics' => ['name' => 'Edora Cosmetics', 'icon' => 'lucide-spray-can'],
        'apartments' => ['name' => 'Edora Apartments', 'icon' => 'lucide-building-2'],
    ],

];
