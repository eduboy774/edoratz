<?php

use App\Models\Company;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/language/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', array_keys(config('edora.locales')))->name('language');

// Placeholders so every menu link works. Phases 3 and 4 replace them with the real pages.
Route::view('/about', 'placeholder', ['titleKey' => 'site.nav.about'])->name('about');
Route::view('/companies', 'placeholder', ['titleKey' => 'site.nav.companies'])->name('companies.index');
Route::redirect('/companies/academy', '/academy');
Route::get('/companies/{company:slug}', function (Company $company) {
    abort_unless($company->is_active, 404);

    return view('placeholder', ['title' => $company->name]);
})->name('companies.show');
Route::view('/academy', 'placeholder', ['titleKey' => 'site.nav.academy'])->name('academy');
Route::view('/academy/apply', 'placeholder', ['titleKey' => 'site.nav.apply'])->name('academy.apply');
Route::view('/contact', 'placeholder', ['titleKey' => 'site.nav.contact'])->name('contact');
Route::view('/privacy', 'placeholder', ['titleKey' => 'site.nav.privacy'])->name('privacy');
