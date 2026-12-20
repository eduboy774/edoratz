<?php

use App\Http\Controllers\AcademyController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/companies', [PageController::class, 'companies'])->name('companies.index');
Route::redirect('/companies/academy', '/academy');
Route::get('/companies/{company:slug}', [PageController::class, 'company'])->name('companies.show');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::get('/language/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', array_keys(config('edora.locales')))->name('language');

Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');
Route::get('/contact/thanks', [EnquiryController::class, 'thanks'])->name('enquiries.thanks');

Route::get('/academy', [AcademyController::class, 'index'])->name('academy');
Route::get('/academy/apply', [AcademyController::class, 'create'])->name('academy.apply');
Route::post('/academy/apply', [AcademyController::class, 'store'])->name('academy.store');
Route::get('/academy/apply/received', [AcademyController::class, 'received'])->name('academy.received');

// No visitor data is needed here, so search engines do not fill the sessions table
Route::withoutMiddleware('web')->group(function () {
    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
});

// Gives the "not found" page the visitor's language
Route::fallback(fn () => abort(404));
