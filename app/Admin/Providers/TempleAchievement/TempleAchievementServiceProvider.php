<?php

namespace App\Admin\Providers\TempleAchievement;

use App\Admin\Observers\TempleAchievementObserver;
use App\Admin\Repositories\Contracts\TempleAchievementRepositoryInterface;
use App\Admin\Repositories\Impl\TempleAchievementRepositoryImpl;
use App\Models\TempleAchievement;
use Illuminate\Support\ServiceProvider;

class TempleAchievementServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleAchievementRepositoryInterface::class,
            TempleAchievementRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleAchievement::observe(TempleAchievementObserver::class);
    }
}
