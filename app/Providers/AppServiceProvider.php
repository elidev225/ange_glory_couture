<?php

namespace App\Providers;

use App\Enums\CustomRequestStatus;
use App\Enums\MessageStatus;
use App\Enums\OrderStatus;
use App\Models\ContactMessage;
use App\Models\CustomRequest;
use App\Models\Order;
use App\Models\User;
use App\Support\Settings;
use App\Support\WhatsApp;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Settings::class);
        $this->app->singleton(WhatsApp::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(fn (User $user, string $token): string => route('admin.password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]));

        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-settings', fn (User $user): bool => $user->isAdmin());

        RateLimiter::for('login-code', function (Request $request): Limit {
            return Limit::perMinute(5)->by(Str::lower($request->string('email')).'|'.$request->ip());
        });

        RateLimiter::for('public-forms', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('admin-login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(Str::lower($request->string('email')).'|'.$request->ip());
        });

        View::composer(['layouts.site', 'site.*', 'account.*'], function ($view): void {
            $view->with([
                'settings' => app(Settings::class),
                'whatsapp' => app(WhatsApp::class),
            ]);
        });

        View::composer('layouts.admin', function ($view): void {
            $view->with('adminCounts', [
                'orders' => Order::query()->where('status', OrderStatus::New)->count(),
                'requests' => CustomRequest::query()->where('status', CustomRequestStatus::New)->count(),
                'messages' => ContactMessage::query()->where('status', MessageStatus::Unread)->count(),
            ]);
        });
    }
}
