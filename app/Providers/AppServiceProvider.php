<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
        // Page links (Previous 1 2 3 Next) styled with Bootstrap instead of Tailwind
        Paginator::useBootstrapFive();

        // A view composer: every time the main layout is drawn, give it the list of
        // categories for the navbar dropdown. So no controller has to load them.
        View::composer('components.layout', function ($view) {
            $view->with('navCategories', Category::orderBy('name')->get());
        });
    }
}
