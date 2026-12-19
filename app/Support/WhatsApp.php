<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Enquiry;
use Illuminate\Support\Str;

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

    /** Continues a saved enquiry: names the company and service, and repeats the message (FR-11). */
    public static function forEnquiry(Enquiry $enquiry): string
    {
        $about = $enquiry->company->name.($enquiry->service ? ' - '.$enquiry->service->title : '');

        $message = __('site.whatsapp.enquiry', ['name' => $enquiry->name, 'about' => $about])
            ."\n\n".Str::limit($enquiry->message, 500);

        return self::link($message, $enquiry->company->whatsapp_number);
    }
}
