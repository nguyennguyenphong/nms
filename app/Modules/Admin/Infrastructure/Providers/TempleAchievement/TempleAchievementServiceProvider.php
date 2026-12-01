<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleAchievement;

use App\Models\TempleAchievement;
use App\Modules\Admin\Application\Contracts\Repositories\TempleAchievementRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleAchievementObserver;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleAchievementRepositoryImpl;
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
