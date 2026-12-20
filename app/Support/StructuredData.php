<?php

namespace App\Support;

use App\Models\Company;
use App\Settings\SiteSettings;
use Illuminate\Support\HtmlString;

/** schema.org details for search engines (NF-04). Only facts from the admin panel; empty ones are left out. */
class StructuredData
{
    public static function for(?Company $company = null): HtmlString
    {
        $settings = app(SiteSettings::class);
        $group = url('/').'#organization';

        $contact = array_filter([
            'telephone' => Phone::normalize($settings->phones[0] ?? ''),
            'email' => $settings->email,
        ]);

        $graph = [
            array_filter([
                '@type' => 'Organization',
                '@id' => $group,
                'name' => 'Edora Group',
                'url' => url('/'),
                'logo' => asset('favicon.svg'),
                'description' => __('site.description'),
                'sameAs' => array_values($settings->socialLinks()),
                ...$contact,
            ]),
            array_filter([
                '@type' => 'LocalBusiness',
                '@id' => url('/').'#shop',
                'name' => 'Edora Group',
                'url' => route('contact'),
                'image' => asset('share.jpg'),
                'address' => ['@type' => 'PostalAddress', 'streetAddress' => $settings->address, 'addressCountry' => 'TZ'],
                'hasMap' => $settings->map_url,
                'parentOrganization' => ['@id' => $group],
                ...$contact,
            ]),
        ];

        if ($company) {
            $graph[] = [
                '@type' => 'Organization',
                '@id' => $company->url.'#company',
                'name' => $company->name,
                'url' => $company->url,
                'description' => $company->short_description,
                'parentOrganization' => ['@id' => $group],
            ];
        }

        // The HEX flags keep admin text from closing the script element
        $json = json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP,
        );

        return new HtmlString('<script type="application/ld+json">'.$json.'</script>');
    }
}
