<?php

namespace App\Modules\Common\Presentation\Http\Middleware;

use App\Models\TempleInfo;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $adminUser = $request->user('admin');
        $navigationLink = function (
            string $labelKey,
            string $routeName,
            string $icon,
            array $routePatterns = []
        ) use ($request): array {
            $routePatterns = $routePatterns === [] ? [$routeName] : $routePatterns;

            return [
                'label' => trans('admin.layout.sidebar.'.$labelKey),
                'href' => route($routeName),
                'icon' => $icon,
                'active' => $request->routeIs(...$routePatterns),
                'inertia' => in_array($routeName, [
                    'admin.dashboard.index',
                    'admin.temple-event-category.index',
                    'admin.dharma-voice-category.index',
                    'admin.dharma-voice.index',
                    'admin.dharma-voice.create',
                    'admin.temple-scripture-category.index',
                    'admin.temple-info.index',
                    'admin.monastic.index',
                    'admin.temple-abbot.index',
                    'admin.temple-abbot.create',
                ], true),
            ];
        };
        $navigationMenu = function (
            string $labelKey,
            string $icon,
            array $children,
            array $routePatterns
        ) use ($request): array {
            return [
                'label' => trans('admin.layout.sidebar.'.$labelKey),
                'icon' => $icon,
                'active' => $request->routeIs(...$routePatterns),
                'children' => $children,
            ];
        };
        $navigationGroup = static fn (string $labelKey, array $items): array => [
            'label' => trans('admin.layout.sidebar.'.$labelKey),
            'items' => $items,
        ];

        return [
            ...parent::share($request),
            'locale' => app()->getLocale(),
            'localeOptions' => collect(config('app.locales', []))
                ->map(fn (string $label, string $locale) => [
                    'value' => $locale,
                    'label' => trans($label),
                ])
                ->values()
                ->all(),
            'translations' => [
                'admin' => trans('admin'),
            ],
            'mediaConfig' => [
                'imageMaxFiles' => (int) config('media.image.max_files', 15),
                'imageMaxSizeKb' => (int) config('media.image.max_size', 10240),
                'documentMaxFiles' => (int) config('media.document.max_files', 3),
                'documentMaxSizeKb' => (int) config('media.document.max_size', 20480),
                'videoMaxFiles' => (int) config('media.video.max_files', 1),
                'videoMaxSizeKb' => (int) config('media.video.max_size', 102400),
                'audioMaxFiles' => (int) config('media.audio.max_files', 2),
                'audioMaxSizeKb' => (int) config('media.audio.max_size', 30720),
            ],
            'admin' => [
                'user' => $adminUser ? [
                    'username' => $adminUser->username,
                    'email' => $adminUser->email,
                ] : null,
                'templeInfo' => fn (): ?array => $this->resolveAdminTempleInfo(),
                'navigation' => [
                    $navigationGroup('workspace', [
                        $navigationLink('overview', 'admin.dashboard.index', 'dashboard', ['admin.dashboard.*']),
                    ]),
                    $navigationGroup('dharmaEducation', [
                        $navigationMenu('eventsTitle', 'calendar', [
                            $navigationLink('eventsList', 'admin.temple-event.index', 'list', ['admin.temple-event.index', 'admin.temple-event.detail']),
                            $navigationLink('eventsCreate', 'admin.temple-event.create', 'plus'),
                            $navigationLink('eventCategories', 'admin.temple-event-category.index', 'folder', ['admin.temple-event-category.*']),
                        ], ['admin.temple-event.*', 'admin.temple-event-category.*']),
                        $navigationMenu('retreatsTitle', 'retreat', [
                            $navigationLink('retreatsList', 'admin.retreat.index', 'list', ['admin.retreat.index', 'admin.retreat.list', 'admin.retreat.edit', 'admin.retreat.detail']),
                            $navigationLink('retreatsCreate', 'admin.retreat.create', 'plus'),
                            $navigationLink('retreatsCategories', 'admin.retreat-category.index', 'folder', ['admin.retreat-category.*']),
                        ], ['admin.retreat.*', 'admin.retreat-category.*']),
                        $navigationMenu('dharmaVoicesTitle', 'activity', [
                            $navigationLink('dharmaVoicesList', 'admin.dharma-voice.index', 'list', ['admin.dharma-voice.index', 'admin.dharma-voice.edit', 'admin.dharma-voice.show']),
                            $navigationLink('dharmaVoicesCreate', 'admin.dharma-voice.create', 'plus'),
                            $navigationLink('dharmaVoicesCategories', 'admin.dharma-voice-category.index', 'folder', ['admin.dharma-voice-category.*']),
                        ], ['admin.dharma-voice.*', 'admin.dharma-voice-category.*']),
                        $navigationMenu('scripturesTitle', 'book', [
                            $navigationLink('scripturesList', 'admin.temple-scripture.index', 'list', ['admin.temple-scripture.index', 'admin.temple-scripture.detail']),
                            $navigationLink('scripturesCreate', 'admin.temple-scripture.create', 'plus'),
                            $navigationLink('scripturesCategories', 'admin.temple-scripture-category.index', 'folder', ['admin.temple-scripture-category.*']),
                        ], ['admin.temple-scripture.*', 'admin.temple-scripture-category.*']),
                    ]),
                    $navigationGroup('meritCharity', [
                        $navigationMenu('donationsTitle', 'heart', [
                            $navigationLink('donationsList', 'admin.donation.index', 'list', ['admin.donation.index', 'admin.donation.detail']),
                            $navigationLink('donationsCreate', 'admin.donation.create', 'plus'),
                        ], ['admin.donation.*']),
                        $navigationMenu('donationFundsTitle', 'cash', [
                            $navigationLink('donationFundsList', 'admin.donation-fund.index', 'folder', ['admin.donation-fund.index', 'admin.donation-fund.detail']),
                            $navigationLink('donationFundsCreate', 'admin.donation-fund.create', 'plus'),
                        ], ['admin.donation-fund.*']),
                        $navigationMenu('charityActivitiesTitle', 'heart', [
                            $navigationLink('charityActivitiesList', 'admin.charity-activity.index', 'list', ['admin.charity-activity.index', 'admin.charity-activity.detail']),
                            $navigationLink('charityActivitiesCreate', 'admin.charity-activity.create', 'plus'),
                        ], ['admin.charity-activity.*']),
                    ]),
                    $navigationGroup('mediaNews', [
                        $navigationMenu('newsTitle', 'news', [
                            $navigationLink('newsList', 'admin.temple-news.index', 'list', ['admin.temple-news.index', 'admin.temple-news.detail']),
                            $navigationLink('newsCreate', 'admin.temple-news.create', 'plus'),
                            $navigationLink('newsCategories', 'admin.temple-news-category.index', 'folder', ['admin.temple-news-category.*']),
                        ], ['admin.temple-news.*', 'admin.temple-news-category.*']),
                        $navigationMenu('mediaTitle', 'media', [
                            $navigationLink('galleryCategories', 'admin.temple-gallery-category.index', 'folder', ['admin.temple-gallery-category.*']),
                            $navigationLink('galleryList', 'admin.temple-gallery.index', 'list', ['admin.temple-gallery.index', 'admin.temple-gallery.detail', 'admin.temple-gallery.show']),
                            $navigationLink('galleryCreate', 'admin.temple-gallery.create', 'plus'),
                        ], ['admin.temple-gallery.*', 'admin.temple-gallery-category.*']),
                        $navigationMenu('notificationsTitle', 'bell', [
                            $navigationLink('notificationsList', 'admin.temple-notification-campaign.index', 'list', ['admin.temple-notification-campaign.index', 'admin.temple-notification-campaign.detail']),
                            $navigationLink('notificationsCreate', 'admin.temple-notification-campaign.create', 'plus'),
                            $navigationLink('notificationsCategories', 'admin.temple-notification-category.index', 'folder', ['admin.temple-notification-category.*']),
                            $navigationLink('notificationsTemplates', 'admin.temple-notification-template.index', 'file', ['admin.temple-notification-template.*']),
                            $navigationLink('notificationsLogs', 'admin.temple-notification-log.index', 'history', ['admin.temple-notification-log.*']),
                        ], ['admin.temple-notification-campaign.*', 'admin.temple-notification-category.*', 'admin.temple-notification-template.*', 'admin.temple-notification-log.*']),
                    ]),
                    $navigationGroup('templeCommunity', [
                        $navigationLink('templeInformation', 'admin.temple-info.index', 'building', ['admin.temple-info.*']),
                        $navigationLink('monastics', 'admin.monastic.index', 'users', ['admin.monastic.*']),
                        $navigationMenu('abbotsTitle', 'users', [
                            $navigationLink('abbotsList', 'admin.temple-abbot.index', 'list', ['admin.temple-abbot.index', 'admin.temple-abbot.detail', 'admin.temple-abbot.edit', 'admin.temple-abbot.show']),
                            $navigationLink('abbotsCreate', 'admin.temple-abbot.create', 'plus'),
                        ], ['admin.temple-abbot.*']),
                        $navigationLink('templeRules', 'admin.rules.index', 'check', ['admin.rules.*']),
                        $navigationLink('buddhists', 'admin.buddhist.index', 'users', ['admin.buddhist.*']),
                        $navigationLink('emailSubscribers', 'admin.email-subscriber.index', 'mail', ['admin.email-subscriber.*']),
                    ]),
                    $navigationGroup('systemManagement', [
                        $navigationMenu('usersTitle', 'users', [
                            $navigationLink('usersList', 'admin.user.list', 'list', ['admin.user.list', 'admin.user.show', 'admin.user.confirmDelete']),
                            $navigationLink('usersCreate', 'admin.user.create', 'plus'),
                        ], ['admin.user.*']),
                        $navigationMenu('rolesTitle', 'shield', [
                            $navigationLink('rolesList', 'admin.role.list', 'list', ['admin.role.list', 'admin.role.show', 'admin.role.confirmDelete']),
                            $navigationLink('rolesCreate', 'admin.role.create', 'plus'),
                        ], ['admin.role.*']),
                        $navigationMenu('permissionsTitle', 'settings', [
                            $navigationLink('permissionsList', 'admin.permission.list', 'list', ['admin.permission.list', 'admin.permission.show', 'admin.permission.confirmDelete']),
                            $navigationLink('permissionsCreate', 'admin.permission.create', 'plus'),
                        ], ['admin.permission.*']),
                        $navigationMenu('roleUsersTitle', 'users', [
                            $navigationLink('roleUsersList', 'admin.role-user.list', 'list', ['admin.role-user.list', 'admin.role-user.show', 'admin.role-user.confirmDelete']),
                            $navigationLink('roleUsersCreate', 'admin.role-user.create', 'plus'),
                        ], ['admin.role-user.*']),
                        $navigationMenu('permissionRolesTitle', 'shield', [
                            $navigationLink('permissionRolesList', 'admin.permission-role.list', 'list', ['admin.permission-role.list', 'admin.permission-role.show', 'admin.permission-role.confirmDelete']),
                            $navigationLink('permissionRolesCreate', 'admin.permission-role.create', 'plus'),
                        ], ['admin.permission-role.*']),
                        $navigationMenu('logsTitle', 'activity', [
                            $navigationLink('activityLogs', 'admin.activity-log.index', 'list', ['admin.activity-log.*']),
                            $navigationLink('securityLogs', 'admin.security-log.list', 'shield', ['admin.security-log.*']),
                        ], ['admin.activity-log.*', 'admin.security-log.*']),
                        $navigationMenu('settingsTitle', 'settings', [
                            $navigationLink('generalSettings', 'admin.setting.index', 'settings', ['admin.setting.*']),
                            $navigationLink('legalAndPolicies', 'admin.policy-term.index', 'fileCheck', ['admin.policy-term.*']),
                            $navigationLink('exportTemplates', 'admin.template-export.list', 'download', ['admin.template-export.*']),
                            $navigationLink('menuConfiguration', 'admin.temple-menu.list', 'menu', ['admin.temple-menu.*']),
                        ], ['admin.setting.*', 'admin.policy-term.*', 'admin.template-export.*', 'admin.temple-menu.*']),
                    ]),
                ],
                'routes' => [
                    'dashboard' => route('admin.dashboard.index'),
                    'news' => route('admin.temple-news.index'),
                    'newsCreate' => route('admin.temple-news.create'),
                    'events' => route('admin.temple-event.index'),
                    'retreats' => route('admin.retreat.index'),
                    'logout' => route('admin.auth.logout'),
                    'authLogin' => route('admin.auth.login'),
                    'authLoginPost' => route('admin.auth.login.post'),
                    'authForgotPassword' => route('admin.auth.forgotPassword'),
                    'authForgotPasswordPost' => route('admin.auth.forgotPassword.post'),
                    'authVerifyOtp' => route('admin.auth.verifyOtp'),
                    'authVerifyOtpPost' => route('admin.auth.verifyOtp.post'),
                    'authConfirmPassword' => route('admin.auth.confirmPassword'),
                    'authConfirmPasswordPost' => route('admin.auth.confirmPassword.post'),
                    'authResendOtp' => route('admin.auth.resendOtp'),
                    'localeSwitch' => route('lang.switch'),
                ],
            ],
            'flash' => [
                'type' => fn () => $request->session()->get('type'),
                'message' => fn () => $request->session()->get('message'),
            ],
            'turnstile' => fn (): array => [
                'enabled' => app(TurnstileService::class)->isEnabled(),
                'siteKey' => app(TurnstileService::class)->siteKey(),
            ],
            'systemSettings' => fn (): array => app(SystemSettingService::class)->getPublicSettings(),
        ];
    }

    /**
     * @return array{name: string|null, slogan: string|null, logo: string|null}|null
     */
    private function resolveAdminTempleInfo(): ?array
    {
        try {
            return Cache::remember(
                TempleInfoService::CACHE_KEY,
                now()->addHours(6),
                static function (): ?array {
                    $templeInfo = TempleInfo::query()->first(['name', 'slogan', 'logo']);

                    if (! $templeInfo) {
                        return null;
                    }

                    return [
                        'name' => $templeInfo->name,
                        'slogan' => $templeInfo->slogan,
                        'logo' => $templeInfo->logo,
                    ];
                }
            );
        } catch (\Throwable) {
            return null;
        }
    }
}
