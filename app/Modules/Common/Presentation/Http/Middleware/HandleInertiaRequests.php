<?php

namespace App\Modules\Common\Presentation\Http\Middleware;

use App\Models\TempleInfo;
use App\Models\User;
use App\Models\VolunteerTeam;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\Services\TempleRefugeRegistration\TempleRefugePeriodService;
use App\Modules\Common\Application\Services\Announcement\UserAnnouncementService;
use App\Modules\Common\Application\Services\Authorization\AdminAuthorizationService;
use App\Modules\Common\Application\Services\Cloudflare\TurnstileService;
use App\Modules\Common\Application\Services\Menu\AdminMenuService;
use App\Modules\Common\Application\Services\Setting\SystemSettingService;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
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
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'locale' => app()->getLocale(),
            'localeOptions' => $this->localeOptions(),
            'translations' => [
                'admin' => trans('admin'),
            ],
            'mediaConfig' => $this->mediaConfig(),
            'admin' => $this->adminSharedData($request),
            'notifications' => fn (): array => $this->sharedNotifications($request),
            'flash' => [
                'type' => fn () => $request->session()->get('type'),
                'message' => fn () => $request->session()->get('message'),
            ],
            'turnstile' => fn (): array => [
                'enabled' => app(TurnstileService::class)->isEnabled(),
                'siteKey' => app(TurnstileService::class)->siteKey(),
            ],
            'systemSettings' => fn (): array => app(SystemSettingService::class)->getPublicSettings(),
            'refugeRegistration' => function (): array {
                $period = app(TempleRefugePeriodService::class)->getCurrentOpenPeriod();
                $ceremonyDate = $period?->ceremony_date;

                $formattedDate = match (true) {
                    $ceremonyDate instanceof CarbonInterface => $ceremonyDate->format('Y-m-d'),
                    is_string($ceremonyDate) && $ceremonyDate !== '' => Date::parse($ceremonyDate)->format('Y-m-d'),
                    default => null,
                };

                return [
                    'isOpen' => $period !== null,
                    'title' => $period?->title,
                    'ceremonyDate' => $formattedDate,
                    'url' => route('refuge-registration.index'),
                ];
            },
            'volunteerRegistration' => function (): array {
                $openCount = VolunteerTeam::query()->currentlyOpenRegistration()->count();

                return [
                    'isOpen' => $openCount > 0,
                    'openTeamsCount' => $openCount,
                    'url' => route('volunteer-registration.index'),
                ];
            },
        ];
    }

    /**
     * @return list<array{value: string, label: mixed}>
     */
    private function localeOptions(): array
    {
        return collect(config('app.locales', []))
            ->map(fn (string $label, string $locale) => [
                'value' => $locale,
                'label' => trans($label),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, int>
     */
    private function mediaConfig(): array
    {
        return [
            'imageMaxFiles' => (int) config('media.image.max_files', 15),
            'imageMaxSizeKb' => (int) config('media.image.max_size', 10240),
            'documentMaxFiles' => (int) config('media.document.max_files', 3),
            'documentMaxSizeKb' => (int) config('media.document.max_size', 20480),
            'videoMaxFiles' => (int) config('media.video.max_files', 1),
            'videoMaxSizeKb' => (int) config('media.video.max_size', 102400),
            'audioMaxFiles' => (int) config('media.audio.max_files', 2),
            'audioMaxSizeKb' => (int) config('media.audio.max_size', 30720),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function adminSharedData(Request $request): array
    {
        $adminUser = $request->user('admin');
        $authService = app(AdminAuthorizationService::class);
        $isSuperadmin = $adminUser instanceof User && $adminUser->hasRole('superadmin');
        $rawId = $request->route('id');
        $recordId = is_numeric($rawId) ? (int) $rawId : null;

        return [
            'user' => $adminUser instanceof User ? [
                'username' => $adminUser->username,
                'email' => $adminUser->email,
                'user_avatar' => $adminUser->user_avatar,
                'is_superadmin' => $isSuperadmin,
                'roles' => $adminUser->roles()->pluck('role.role_name')->values()->all(),
                'permissions' => $authService->getEffectivePermissionsForUser($adminUser),
            ] : null,
            'abilities' => $authService->resolveModuleAbilities(
                $adminUser instanceof User ? $adminUser : null,
                $request->route()?->getName(),
                $request->method(),
                $recordId,
            ),
            'templeInfo' => fn (): ?array => $this->resolveAdminTempleInfo(),
            'navigation' => $this->adminNavigation($request),
            'routes' => $this->adminRoutes(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function adminNavigation(Request $request): array
    {
        $adminUser = $request->user('admin');
        if (! ($adminUser instanceof User)) {
            return [];
        }

        $dynamicNavigation = app(AdminMenuService::class)->resolveAdminNavigation($request, $adminUser);
        if ($dynamicNavigation !== null) {
            return $dynamicNavigation;
        }

        $authService = app(AdminAuthorizationService::class);

        $navigationLink = function (
            string $labelKey,
            string $routeName,
            string $icon,
            array $routePatterns = []
        ) use ($request, $adminUser, $authService): ?array {
            if (! $authService->canAccessRoute($adminUser, $routeName, 'GET')) {
                return null;
            }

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
        ) use ($request): ?array {
            $visibleChildren = array_values(array_filter($children));
            if ($visibleChildren === []) {
                return null;
            }

            return [
                'label' => trans('admin.layout.sidebar.'.$labelKey),
                'icon' => $icon,
                'active' => $request->routeIs(...$routePatterns),
                'children' => $visibleChildren,
            ];
        };

        $navigationGroup = static function (string $labelKey, array $items): ?array {
            $visibleItems = array_values(array_filter($items));
            if ($visibleItems === []) {
                return null;
            }

            return [
                'label' => trans('admin.layout.sidebar.'.$labelKey),
                'items' => $visibleItems,
            ];
        };

        return array_values(array_filter([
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
                    $navigationLink('retreatsList', 'admin.retreat.index', 'list', ['admin.retreat.index', 'admin.retreat.index', 'admin.retreat.edit', 'admin.retreat.detail']),
                    $navigationLink('retreatsCreate', 'admin.retreat.create', 'plus'),
                    $navigationLink('retreatsCategories', 'admin.retreat-category.index', 'folder', ['admin.retreat-category.*']),
                ], ['admin.retreat.*', 'admin.retreat-category.*']),
                $navigationMenu('dharmaVoicesTitle', 'volume', [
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
                $navigationMenu('charityActivitiesTitle', 'sparkles', [
                    $navigationLink('charityActivitiesList', 'admin.charity-activity.index', 'list', ['admin.charity-activity.index', 'admin.charity-activity.detail']),
                    $navigationLink('charityActivitiesCreate', 'admin.charity-activity.create', 'plus'),
                ], ['admin.charity-activity.*']),
            ]),
            $navigationGroup('mediaNews', [
                $navigationMenu('newsTitle', 'news', [
                    $navigationLink('newsList', 'admin.temple-news.index', 'list', ['admin.temple-news.index', 'admin.temple-news.detail']),
                    $navigationLink('newsCreate', 'admin.temple-news.create', 'plus'),
                    $navigationLink('newsCategories', 'admin.temple-news-category.index', 'folder', ['admin.temple-news-category.*']),
                    $navigationLink('templeTags', 'admin.temple-tags.index', 'tag', ['admin.temple-tags.*']),
                    $navigationLink('comments', 'admin.comments.index', 'messageDots', ['admin.comments.*']),
                ], ['admin.temple-news.*', 'admin.temple-news-category.*', 'admin.temple-tags.*', 'admin.comments.*']),
                $navigationLink('webAnnouncements', 'admin.temple-web-announcements.index', 'announcement', ['admin.temple-web-announcements.*']),
                $navigationLink('templeHeroes', 'admin.temple-heroes.index', 'layout', ['admin.temple-heroes.*']),
                $navigationLink('faqs', 'admin.faqs.index', 'help', ['admin.faqs.*']),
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
                $navigationLink('templeAchievements', 'admin.temple-achievements.index', 'award', ['admin.temple-achievements.*']),
                $navigationLink('monastics', 'admin.monastic.index', 'userCheck', ['admin.monastic.*']),
                $navigationMenu('abbotsTitle', 'abbot', [
                    $navigationLink('abbotsList', 'admin.temple-abbot.index', 'list', ['admin.temple-abbot.index', 'admin.temple-abbot.detail', 'admin.temple-abbot.edit', 'admin.temple-abbot.show']),
                    $navigationLink('abbotsCreate', 'admin.temple-abbot.create', 'plus'),
                ], ['admin.temple-abbot.*']),
                $navigationLink('templeRules', 'admin.rules.index', 'check', ['admin.rules.*']),
                $navigationLink('buddhists', 'admin.buddhist.index', 'users', ['admin.buddhist.*']),
                $navigationLink('refugeRegistrations', 'admin.temple-refuge-registrations.index', 'certificate', ['admin.temple-refuge-registrations.*']),
                $navigationMenu('volunteersTitle', 'usersGroup', [
                    $navigationLink('volunteerTeams', 'admin.volunteer-teams.index', 'users', ['admin.volunteer-teams.*']),
                    $navigationLink('volunteerTeamMembers', 'admin.volunteer-team-members.index', 'userCheck', ['admin.volunteer-team-members.*']),
                    $navigationLink('volunteerAssignments', 'admin.volunteer-assignments.index', 'clipboardList', ['admin.volunteer-assignments.*']),
                ], ['admin.volunteer-teams.*', 'admin.volunteer-team-members.*', 'admin.volunteer-assignments.*']),
                $navigationLink('emailSubscribers', 'admin.email-subscriber.index', 'mail', ['admin.email-subscriber.*']),
            ]),
            $navigationGroup('systemManagement', [
                $navigationMenu('usersTitle', 'users', [
                    $navigationLink('usersList', 'admin.user.index', 'list', ['admin.user.index', 'admin.user.show', 'admin.user.confirmDelete']),
                    $navigationLink('usersCreate', 'admin.user.create', 'plus'),
                ], ['admin.user.*']),
                $navigationMenu('rolesTitle', 'userShield', [
                    $navigationLink('rolesList', 'admin.role.index', 'list', ['admin.role.index', 'admin.role.show', 'admin.role.confirmDelete']),
                    $navigationLink('rolesCreate', 'admin.role.create', 'plus'),
                ], ['admin.role.*']),
                $navigationMenu('permissionsTitle', 'key', [
                    $navigationLink('permissionsList', 'admin.permission.index', 'list', ['admin.permission.index', 'admin.permission.show', 'admin.permission.confirmDelete']),
                    $navigationLink('permissionsCreate', 'admin.permission.create', 'plus'),
                ], ['admin.permission.*']),
                $navigationMenu('roleUsersTitle', 'userCheck', [
                    $navigationLink('roleUsersList', 'admin.role-user.index', 'list', ['admin.role-user.index', 'admin.role-user.show', 'admin.role-user.confirmDelete']),
                    $navigationLink('roleUsersCreate', 'admin.role-user.create', 'plus'),
                ], ['admin.role-user.*']),
                $navigationMenu('permissionRolesTitle', 'lockCheck', [
                    $navigationLink('permissionRolesList', 'admin.permission-role.index', 'list', ['admin.permission-role.index', 'admin.permission-role.show', 'admin.permission-role.confirmDelete']),
                    $navigationLink('permissionRolesCreate', 'admin.permission-role.create', 'plus'),
                ], ['admin.permission-role.*']),
                $navigationLink('roleMenuPermissions', 'admin.role-menu-permissions.index', 'shieldCheck', ['admin.role-menu-permissions.*']),
                $navigationLink('userSessions', 'admin.user-sessions.index', 'clock', ['admin.user-sessions.*']),
                $navigationMenu('logsTitle', 'activity', [
                    $navigationLink('activityLogs', 'admin.activity-log.index', 'database', ['admin.activity-log.*']),
                    $navigationLink('securityLogs', 'admin.security-log.index', 'shield', ['admin.security-log.*']),
                ], ['admin.activity-log.*', 'admin.security-log.*']),
                $navigationMenu('settingsTitle', 'settings', [
                    $navigationLink('generalSettings', 'admin.setting.index', 'settings', ['admin.setting.*']),
                    $navigationLink('staticPages', 'admin.pages.index', 'fileCheck', ['admin.pages.*']),
                    $navigationLink('exportTemplates', 'admin.export-templates.index', 'fileSpreadsheet', ['admin.export-templates.*']),
                    $navigationLink('menuConfiguration', 'admin.temple-menus.index', 'menu', ['admin.temple-menus.*']),
                ], ['admin.setting.*', 'admin.pages.*', 'admin.export-templates.*', 'admin.temple-menus.*']),
            ]),
        ]));
    }

    /**
     * @return array<string, string>
     */
    private function adminRoutes(): array
    {
        return [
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
            'settings' => route('admin.account.settings'),
            'appearance' => route('admin.setting.index', ['group' => 'appearance']),
            'security' => route('admin.account.security'),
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

    /**
     * @return array{unreadCount: int}
     */
    private function sharedNotifications(Request $request): array
    {
        $user = $request->user('admin') ?? $request->user('web') ?? $request->user();
        if (! $user instanceof User) {
            return ['unreadCount' => 0];
        }

        try {
            return [
                'unreadCount' => app(UserAnnouncementService::class)->getUnreadCount($user),
            ];
        } catch (\Throwable) {
            return ['unreadCount' => 0];
        }
    }
}
