<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Faq;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

/** The public pages (SRS section 3). */
class PageController extends Controller
{
    public function home(): View
    {
        return view('home', ['page' => $this->page('home'), 'companies' => $this->visibleCompanies()]);
    }

    public function about(): View
    {
        return view('about', ['page' => $this->page('about'), 'companies' => $this->visibleCompanies()]);
    }

    public function privacy(): View
    {
        return view('privacy', ['page' => $this->page('privacy')]);
    }

    public function contact(): View
    {
        return view('contact', [
            'page' => $this->page('contact'),
            'faqs' => Faq::whereNull('company_id')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function companies(): View
    {
        return view('companies.index', ['page' => $this->page('companies'), 'companies' => $this->visibleCompanies()]);
    }

    public function company(Company $company): View
    {
        abort_unless($company->is_active, 404);

        $company->load(['services' => fn ($query) => $query->where('is_active', true), 'points', 'faqs', 'media']);

        return view('companies.show', [
            'company' => $company,
            'others' => $this->visibleCompanies()->except($company->id),
        ]);
    }

    private function page(string $key): Page
    {
        return Page::where('key', $key)->firstOrFail();
    }

    /** @return Collection<int, Company> */
    private function visibleCompanies(): Collection
    {
        return Company::visible()->get();
    }
}
