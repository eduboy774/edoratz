<?php

namespace App\Support;

class WhatsApp
{
    /** A wa.me link that opens a chat with the message already written (FR-07). */
    public static function link(?string $message = null, ?string $number = null): string
    {
        $number ??= config('edora.whatsapp');
        $message ??= __('site.whatsapp.greeting');

        return "https://wa.me/{$number}?text=".rawurlencode($message);
    }
}
