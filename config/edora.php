<?php

/*
| Group details used by the header, footer and WhatsApp links.
|
| Companies are in the database. Phase 6 moves the contact details
| to the admin settings screen (FR-19).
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

    // Waiting for Edora to confirm the official address (SRS section 12.2).
    'email' => null,

    'address' => 'Wajenzi, Dodoma, Tanzania',

    // Choices in the Academy application form: 26 mainland regions, then the 5 in Zanzibar.
    'regions' => [
        'Arusha', 'Dar es Salaam', 'Dodoma', 'Geita', 'Iringa', 'Kagera', 'Katavi', 'Kigoma', 'Kilimanjaro', 'Lindi',
        'Manyara', 'Mara', 'Mbeya', 'Morogoro', 'Mtwara', 'Mwanza', 'Njombe', 'Pwani', 'Rukwa', 'Ruvuma', 'Shinyanga',
        'Simiyu', 'Singida', 'Songwe', 'Tabora', 'Tanga',
        'Kaskazini Unguja', 'Kusini Unguja', 'Mjini Magharibi', 'Kaskazini Pemba', 'Kusini Pemba',
    ],

    // The first super admin, created by "php artisan db:seed".
    'admin' => [
        'name' => env('ADMIN_NAME', 'Edora Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
