<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share cart count globally
        view()->composer('*', function ($view) {
            if (auth()->check()) {
                $cartCount = \App\Models\Cart::where('user_id', auth()->id())
                    ->withCount('items')->first()?->items_count ?? 0;
                $view->with('globalCartCount', $cartCount);
            } else {
                $view->with('globalCartCount', 0);
            }
        });

        // Set Arabic as default locale
        config(['app.locale' => 'ar']);
        config(['app.fallback_locale' => 'ar']);
    }
}
