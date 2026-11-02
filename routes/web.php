<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\LoginController;
use App\Http\Controllers\Account\OrderController;
use App\Http\Controllers\Site\CollectionController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\CustomRequestController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\LocaleController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\PostController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\SearchController;
use App\Http\Controllers\Site\WhatsAppController;
use Illuminate\Support\Facades\Route;

Route::middleware('track-visit')->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('/collections', [CollectionController::class, 'index'])->name('collections.index');
    Route::get('/collections/{collection}', [CollectionController::class, 'show'])->name('collections.show');
    Route::get('/modeles/{product}', [ProductController::class, 'show'])->name('products.show');

    Route::get('/processus', [PageController::class, 'process'])->name('process');
    Route::get('/a-propos', [PageController::class, 'about'])->name('about');

    Route::get('/actualites', [PostController::class, 'index'])->name('posts.index');
    Route::get('/actualites/{post}', [PostController::class, 'show'])->name('posts.show');

    Route::get('/contact', [ContactController::class, 'create'])->name('contact');
    Route::get('/recherche', SearchController::class)->name('search');
});

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:public-forms')->name('contact.store');
Route::post('/processus/demande', [CustomRequestController::class, 'store'])->middleware('throttle:public-forms')->name('custom-requests.store');

Route::get('/langue/{locale}', LocaleController::class)->whereIn('locale', config('app.supported_locales'))->name('locale');
Route::get('/whatsapp', WhatsAppController::class)->name('whatsapp');

Route::prefix('compte')->name('account.')->group(function () {
    Route::middleware('guest:customer')->group(function () {
        Route::get('/connexion', [LoginController::class, 'create'])->name('login');
        Route::post('/connexion', [LoginController::class, 'sendCode'])->middleware('throttle:login-code')->name('login.send');
        Route::get('/verification', [LoginController::class, 'verifyForm'])->name('verify');
        Route::post('/verification', [LoginController::class, 'verify'])->middleware('throttle:login-code')->name('verify.store');
    });

    Route::middleware('auth:customer')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::put('/profil', [AccountController::class, 'update'])->name('profile.update');
        Route::get('/commandes/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout');
    });
});

Route::middleware('auth:customer')->group(function () {
    Route::get('/modeles/{product}/commander', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/modeles/{product}/commander', [OrderController::class, 'store'])->name('orders.store');
});
