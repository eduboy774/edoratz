<?php

use App\Http\Controllers\PageController;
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

// Placeholders so the menu links work. Phase 4 replaces them with the real pages.
Route::view('/academy', 'placeholder', ['titleKey' => 'site.nav.academy'])->name('academy');
Route::view('/academy/apply', 'placeholder', ['titleKey' => 'site.nav.apply'])->name('academy.apply');
