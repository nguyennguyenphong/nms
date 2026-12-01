<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleRule;

use App\Models\TempleRule;
use App\Modules\Admin\Application\Contracts\Repositories\TempleRuleRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleRuleObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleRuleRepositoryImpl;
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
