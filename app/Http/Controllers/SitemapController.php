<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

/** sitemap.xml and robots.txt, always up to date with the admin panel (FR-21). */
class SitemapController extends Controller
{
    public function sitemap(Request $request): SymfonyResponse
    {
        $sitemap = Sitemap::create();

        foreach (Page::all() as $page) {
            $sitemap->add(Url::create($page->url)->setLastModificationDate($page->updated_at));
        }

        foreach (Company::visible()->get() as $company) {
            $sitemap->add(Url::create($company->url)->setLastModificationDate($company->updated_at));
        }

        // The Academy pages exist even while the company itself is hidden
        foreach (['academy', 'academy.apply'] as $name) {
            if (! $sitemap->hasUrl(route($name))) {
                $sitemap->add(route($name));
            }
        }

        return $sitemap->toResponse($request);
    }

    public function robots(): Response
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /language/', '', 'Sitemap: '.route('sitemap')];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
