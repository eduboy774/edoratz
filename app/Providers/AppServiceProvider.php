<?php

namespace App\Providers;

use App\Models\Company;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The header and footer list the companies on every page; the layout passes them on.
        View::composer('components.layout', function ($view) {
            $view->with('companies', Company::visible()->get());
        });

        // The enquiry form is on several pages and always offers every visible company and its services.
        View::composer('components.enquiry-form', function ($view) {
            $view->with('companies', Company::visible()
                ->with(['services' => fn ($query) => $query->where('is_active', true)])
                ->get());
        });
    }
}
