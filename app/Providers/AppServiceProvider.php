<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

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
        // Force HTTPS if requested via a secure proxy in the local environment
        if ($this->app->environment('local')) {
            if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
                URL::forceScheme('https');
            }
        }

        View::composer('public.includes.navbar', function ($view) {
            $view->with('service_links', \App\Models\Service\Service::all());
        });

        // Add company_locations for the footer
        if (Schema::hasTable('company_locations')) {
            View::share('company_locations', \App\Models\Company\CompanyLocation::orderBy('order', 'asc')->get());
        }

        // Add company_links (details) for contact info across the site
        if (Schema::hasTable('company_details')) {
            View::share('company_links', \App\Models\Company\CompanyDetail::first());
        }

        $this->configureRateLimiting();
    }

    /**
     * Configure the rate limiting for the application.
     */
    protected function configureRateLimiting(): void
    {
        \Illuminate\Support\Facades\RateLimiter::for('contact-us', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perDay(10)->by($request->ip())->response(function () {
                return back()->with('info', 'You have reached the daily limit of 10 contact form submissions. Please try again tomorrow.');
            });
        });
    }
}
