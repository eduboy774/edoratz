<?php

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
Route::get('/companies/{slug}', fn (string $slug) => view('placeholder', [
    'title' => config("edora.companies.{$slug}.name"),
]))->whereIn('slug', array_keys(config('edora.companies')))->name('companies.show');
Route::view('/academy', 'placeholder', ['titleKey' => 'site.nav.academy'])->name('academy');
Route::view('/academy/apply', 'placeholder', ['titleKey' => 'site.nav.apply'])->name('academy.apply');
Route::view('/contact', 'placeholder', ['titleKey' => 'site.nav.contact'])->name('contact');
Route::view('/privacy', 'placeholder', ['titleKey' => 'site.nav.privacy'])->name('privacy');
