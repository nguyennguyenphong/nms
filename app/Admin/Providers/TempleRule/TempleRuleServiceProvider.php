<?php

namespace App\Admin\Providers\TempleRule;

use App\Admin\Observers\TempleRuleObserver;
use App\Admin\Repositories\Contracts\TempleRuleRepositoryInterface;
use App\Admin\Repositories\Impl\TempleRuleRepositoryImpl;
use App\Models\TempleRule;
use Illuminate\Support\ServiceProvider;

class TempleRuleServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the singleton repository
        $this->app->singleton(
            TempleRuleRepositoryInterface::class,
            TempleRuleRepositoryImpl::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bind the observer directly to the Model class-string static variant
        // This avoids instantiating the model prematurely during bootstrapping
        TempleRule::observe(TempleRuleObserver::class);
    }
}
