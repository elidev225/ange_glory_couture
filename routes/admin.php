<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [AuthController::class, 'create'])->name('login');
        Route::post('/connexion', [AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
        Route::get('/mot-de-passe-oublie', [PasswordResetController::class, 'request'])->name('password.request');
        Route::post('/mot-de-passe-oublie', [PasswordResetController::class, 'email'])->middleware('throttle:admin-login')->name('password.email');
        Route::get('/reinitialiser/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
        Route::post('/reinitialiser', [PasswordResetController::class, 'update'])->name('password.update');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/deconnexion', [AuthController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/statistiques', StatisticsController::class)->name('statistics');
        Route::post('/traduire', TranslationController::class)->middleware('throttle:60,1')->name('translate');

        Route::resource('modeles', ProductController::class)->except('show')->parameters(['modeles' => 'product'])->names('products');
        Route::delete('/modeles/{product}/images/{image}', [ProductController::class, 'destroyImage'])->scopeBindings()->name('products.images.destroy');
        Route::resource('collections', CollectionController::class)->parameters(['collections' => 'collection']);
        Route::put('/collections/{collection}/ordre', [CollectionController::class, 'reorder'])->name('collections.reorder');
        Route::post('/collections/{collection}/modeles', [CollectionController::class, 'attachProducts'])->name('collections.products.attach');
        Route::delete('/collections/{collection}/modeles/{product}', [CollectionController::class, 'detachProduct'])->name('collections.products.detach');
        Route::resource('actualites', PostController::class)->except('show')->parameters(['actualites' => 'post'])->names('posts');
        Route::delete('/actualites/{post}/images/{image}', [PostController::class, 'destroyImage'])->scopeBindings()->name('posts.images.destroy');
        Route::resource('temoignages', TestimonialController::class)->except('show')->parameters(['temoignages' => 'testimonial'])->names('testimonials');

        Route::get('/commandes', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/commandes/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::put('/commandes/{order}', [OrderController::class, 'update'])->name('orders.update');

        Route::get('/demandes', [CustomRequestController::class, 'index'])->name('custom-requests.index');
        Route::get('/demandes/{customRequest}', [CustomRequestController::class, 'show'])->name('custom-requests.show');
        Route::put('/demandes/{customRequest}', [CustomRequestController::class, 'update'])->name('custom-requests.update');
        Route::get('/demandes/{customRequest}/pieces-jointes/{attachment}', [CustomRequestController::class, 'attachment'])->scopeBindings()->name('custom-requests.attachment');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::put('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('/clientes', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/clientes/{customer}', [CustomerController::class, 'show'])->name('customers.show');

        Route::middleware('can:manage-settings')->group(function () {
            Route::get('/parametres', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/parametres', [SettingController::class, 'update'])->name('settings.update');
            Route::get('/journal', ActivityLogController::class)->name('activity');
        }); 

        Route::middleware('can:manage-users')->group(function () {
            Route::resource('utilisateurs', UserController::class)->except('show')->parameters(['utilisateurs' => 'user'])->names('users');
        });
    });
});
