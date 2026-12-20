<?php

/*
| Fixed lists and first-run values.
|
| Companies are in the database. Phone numbers, address and social links
| are on the admin Settings screen (App\Settings\SiteSettings).
*/

return [

    // Interface languages (FR-09). The first one is the default.
    'locales' => [
        'en' => 'English',
        'sw' => 'Kiswahili',
    ],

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
