<?php

namespace App\Support;

use App\Models\Company;

class WhatsApp
{
    /** A wa.me link that opens a chat with the message already written (FR-07). */
    public static function link(?string $message = null, ?string $number = null): string
    {
        $number ??= config('edora.whatsapp');
        $message ??= __('site.whatsapp.greeting');

        return "https://wa.me/{$number}?text=".rawurlencode($message);
    }

    /** A chat that names the company, on its own number if it has one. */
    public static function forCompany(Company $company): string
    {
        return self::link(__('site.whatsapp.company', ['company' => $company->name]), $company->whatsapp_number);
    }
}
