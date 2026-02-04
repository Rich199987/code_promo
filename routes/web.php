<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\MainController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/', [MainController::class, 'index'])->name('index');

// Actualités
Route::get('/actualites', [MainController::class, 'actualite'])->name('actualites');
Route::get('/actualites/{id}', [MainController::class, 'viewNews'])->name('view_news');

// Obtenir un code promo
Route::get('/formcode', [MainController::class, 'obtenirCodePromo'])->name('formcode');
Route::post('/formcode', [MainController::class, 'genererCodePromo'])->name('generer_code_promo');

// Obtenir une carte de fidélité
Route::get('/formcarte', [MainController::class, 'showLoyaltyCard'])->name('formcarte');
Route::post('/formcarte', [MainController::class, 'storeLoyaltyCard'])->name('formcarte.store');
Route::get('/pdf/carte', [MainController::class, 'showLoyaltyCard'])->name('pdf.carte');

// Produits des partenaires
Route::get('/produits', [MainController::class, 'produits'])->name('produits');

// Produits des partenaires
Route::get('/partenaires', [MainController::class, 'partenaires'])->name('partenaires');

// Recherche
Route::get('/recherche', [MainController::class, 'search'])->name('search');

// À propos
Route::get('/a-propos', [MainController::class, 'about'])->name('about');

// Tableau de bord (authentification requise)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [MainController::class, 'profile'])->name('profile');
    Route::post('/logout', [MainController::class, 'logout'])->name('logout');
});

// Changer la langue
Route::get('/langue/{lang}', [MainController::class, 'setLanguage'])->name('set_language');
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
