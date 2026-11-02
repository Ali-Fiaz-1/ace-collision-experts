<?php

namespace App\Providers;

use App\Services\GoogleReviewsService;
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
        $this->app->singleton(GoogleReviewsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // WAMP ships MariaDB on port 3306 which caps index key length.
        Schema::defaultStringLength(191);

        // Google reviews for the testimonials slider, shared by every page
        // that includes the closing block.
        View::composer('partials.site-closing-sections', function ($view) {
            $google = app(GoogleReviewsService::class);

            $view->with([
                'googleReviews' => $google->reviews(),
                'googleSummary' => $google->summary(),
            ]);
        });
    }
}
