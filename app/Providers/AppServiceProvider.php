<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\CompanyPoint;
use App\Models\Faq;
use App\Models\Service;
use App\Policies\ActivityPolicy;
use App\Policies\ContentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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
        // Links are HTTPS even when the host's proxy talks plain HTTP to PHP (NF-05)
        URL::forceHttps(str_starts_with((string) config('app.url'), 'https://'));

        // Models whose policy Laravel cannot find by name
        foreach ([Service::class, CompanyPoint::class, Faq::class, Media::class] as $content) {
            Gate::policy($content, ContentPolicy::class);
        }
        Gate::policy(Activity::class, ActivityPolicy::class);

        // Photo changes in the activity log (AD-11)
        foreach (['created', 'deleted'] as $event) {
            Media::{$event}(function (Media $media) use ($event) {
                if (auth()->check() && $media->model) {
                    activity()->performedOn($media->model)->event($event)->log("photo {$event}: {$media->file_name}");
                }
            });
        }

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
