<?php

namespace App\Support;

class Phone
{
    /**
     * Turn any usual way of writing a Tanzanian mobile number (0766 577 780, 255766577780, +255 766-577-780)
     * into +255766577780. Returns null when it is not one.
     */
    public static function normalize(string $phone): ?string
    {
        $digits = preg_replace('/[\s().-]+/', '', $phone);

        return preg_match('/^(?:\+?255|0)([67]\d{8})$/D', $digits, $match) ? '+255'.$match[1] : null;
    }
}
