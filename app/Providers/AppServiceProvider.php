<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Support\Facades\Schema;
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
        View::composer('components.layouts.app', function ($view): void {
            $navCategories = Schema::hasTable('categories')
                ? Category::active()->orderBy('sort_order')->take(6)->get()
                : collect();

            $cartCount = Schema::hasTable('carts')
                ? app(CartService::class)->getItemCount(request())
                : 0;

            $view->with([
                'navCategories' => $navCategories,
                'cartCount' => $cartCount,
            ]);
        });
    }
}
