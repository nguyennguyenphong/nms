<?php

namespace App\Modules\Admin\Infrastructure\Providers\TempleMenu;

use App\Modules\Admin\Infrastructure\Persistence\Observers\TempleMenuObserver;
use App\Modules\Admin\Application\Contracts\Repositories\TempleMenuRepositoryInterface;
use App\Modules\Admin\Infrastructure\Persistence\Repositories\TempleMenuRepositoryImpl;
use App\Modules\Admin\Application\Services\TempleMenu\TempleMenuService;
use App\Models\TempleMenu;
use Illuminate\Support\ServiceProvider;

class TempleMenuServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            TempleMenuRepositoryInterface::class,
            TempleMenuRepositoryImpl::class
        );
    }

    public function boot(): void
    {
        TempleMenu::observe(TempleMenuObserver::class);

        view()->composer([
            'components.navbar',
            'components.admin.sidebar',
            'components.sidebar',
        ], function ($view) {
            $menuService = $this->app->make(TempleMenuService::class);
            $allMenus = $menuService->getAll();

            $menuTree = [];
            $menuMap = [];

            // Build map of active admin menu entities
            foreach ($allMenus as $menu) {
                if ($menu->getIsActive() && $menu->getGuardName() === 'admin') {
                    $menuMap[$menu->getId()] = [
                        'entity' => $menu,
                        'children' => [],
                    ];
                }
            }

            // Nest children into parent nodes
            foreach ($menuMap as $id => &$item) {
                $parentId = $item['entity']->getParentId();
                if ($parentId && isset($menuMap[$parentId])) {
                    $menuMap[$parentId]['children'][] = &$item;
                } else {
                    $menuTree[] = &$item;
                }
            }
            unset($item);

            $view->with('navbarMenus', $menuTree);
        });
    }
}
