<?php

namespace Molitor\Search\Providers;

use Illuminate\Support\ServiceProvider;
use Molitor\Search\Services\SearchService;

class SearchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../config/search.php' => config_path('search.php'),
        ], 'search-config');

        $this->mergeConfigFrom(
            __DIR__.'/../../config/search.php', 'search'
        );
    }

    public function register(): void
    {
        $this->app->singleton(SearchService::class);
    }
}
