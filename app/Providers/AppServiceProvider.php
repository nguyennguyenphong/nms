<?php

namespace App\Providers;

use App\Modules\Admin\Infrastructure\Listeners\AuditableModelSubscriber;
use App\Modules\Admin\Infrastructure\Listeners\RbacStateSubscriber;
use App\Modules\Admin\Infrastructure\Listeners\SecurityEventSubscriber;
use App\Modules\Admin\Infrastructure\Providers\AdminServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Admin module
        $this->app->register(AdminServiceProvider::class);
        // Register Repository bindings
        $this->app->register(RepositoryServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Rate limiting can also be configured here if needed
        RateLimiter::for('rate-limit', function ($request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        // Standard website date & time directives
        Blade::directive('datetime', function ($expression) {
            return "<?php echo formatDatetime($expression); ?>";
        });
        Blade::directive('date', function ($expression) {
            return "<?php echo formatDate($expression); ?>";
        });

        // Automatically record enterprise ActivityLog & SecurityLog events and sync RBAC caches/sessions
        Event::subscribe(SecurityEventSubscriber::class);
        Event::subscribe(AuditableModelSubscriber::class);
        Event::subscribe(RbacStateSubscriber::class);

        // Auto-generate empty slugs globally for all Eloquent models
        Event::listen('eloquent.saving: *', function ($event, $payload) {
            $model = $payload[0] ?? null;
            if ($model && $model instanceof Model) {
                $hasSlug = in_array('slug', $model->getFillable()) || array_key_exists('slug', $model->getAttributes());
                if ($hasSlug && empty($model->slug)) {
                    $source = $model->title ?? $model->name ?? $model->question ?? $model->question_text ?? null;
                    if (is_array($source)) {
                        $source = $source['vi'] ?? (reset($source) ?: null);
                    }
                    if (is_string($source) && $source !== '') {
                        $model->slug = Str::slug($source);
                    }
                }
            }
        });
    }
}
