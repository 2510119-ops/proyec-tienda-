<?php

namespace App\Providers;

use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Alimenta el contador del carrito que muestra la navbar del layout.
        View::composer('layouts.app', function ($view) {
            $view->with('totalCarrito', (int) CartItem::query()
                ->when(
                    Auth::check(),
                    fn ($query) => $query->where('user_id', Auth::id()),
                    fn ($query) => $query->whereNull('user_id')->where('session_id', session()->getId())
                )
                ->sum('quantity'));
        });
    }
}
