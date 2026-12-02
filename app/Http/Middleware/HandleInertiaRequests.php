<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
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
                'label' => trans('admin.navigation.items.'.$labelKey),
                'href' => route($routeName),
                'icon' => $icon,
                'active' => $request->routeIs(...$routePatterns),
                'inertia' => in_array($routeName, [
                    'admin.dashboard.index',
                    'admin.temple-event-category.index',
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
                'label' => trans('admin.navigation.items.'.$labelKey),
                'icon' => $icon,
                'active' => $request->routeIs(...$routePatterns),
                'children' => $children,
            ];
        };
        $navigationGroup = static fn (string $labelKey, array $items): array => [
            'label' => trans('admin.navigation.groups.'.$labelKey),
            'items' => $items,
        ];

        return [
            ...parent::share($request),
            'locale' => app()->getLocale(),
            'localeOptions' => collect(config('app.locales', []))
                ->map(fn (string $label, string $locale) => [
                    'value' => $locale,
                    'label' => $label,
                ])
                ->values()
                ->all(),
            'translations' => [
                'admin' => trans('admin'),
            ],
            'admin' => [
                'user' => $adminUser ? [
                    'username' => $adminUser->username,
                    'email' => $adminUser->email,
                ] : null,
                'navigation' => [
                    $navigationGroup('workspace', [
                        $navigationLink('overview', 'admin.dashboard.index', 'dashboard', ['admin.dashboard.*']),
                    ]),
                    $navigationGroup('dharma_education', [
                        $navigationMenu('events_title', 'calendar', [
                            $navigationLink('events_list', 'admin.temple-event.index', 'list', ['admin.temple-event.index', 'admin.temple-event.detail']),
                            $navigationLink('events_create', 'admin.temple-event.create', 'plus'),
                            $navigationLink('event_categories', 'admin.temple-event-category.index', 'folder', ['admin.temple-event-category.*']),
                        ], ['admin.temple-event.*', 'admin.temple-event-category.*']),
                        $navigationMenu('retreats_title', 'retreat', [
                            $navigationLink('retreats_list', 'admin.retreat.index', 'list', ['admin.retreat.index', 'admin.retreat.list', 'admin.retreat.edit', 'admin.retreat.detail']),
                            $navigationLink('retreats_create', 'admin.retreat.create', 'plus'),
                            $navigationLink('retreat_categories', 'admin.retreat-category.index', 'folder', ['admin.retreat-category.*']),
                        ], ['admin.retreat.*', 'admin.retreat-category.*']),
                        $navigationMenu('dharma_voices_title', 'activity', [
                            $navigationLink('dharma_voices_list', 'admin.dharma-voice.index', 'list', ['admin.dharma-voice.index', 'admin.dharma-voice.edit', 'admin.dharma-voice.show']),
                            $navigationLink('dharma_voices_create', 'admin.dharma-voice.create', 'plus'),
                            $navigationLink('dharma_voice_categories', 'admin.dharma-voice-category.list', 'folder', ['admin.dharma-voice-category.*']),
                        ], ['admin.dharma-voice.*', 'admin.dharma-voice-category.*']),
                        $navigationMenu('scriptures_title', 'book', [
                            $navigationLink('scriptures_list', 'admin.temple-scripture.index', 'list', ['admin.temple-scripture.index', 'admin.temple-scripture.detail']),
                            $navigationLink('scriptures_create', 'admin.temple-scripture.create', 'plus'),
                            $navigationLink('scripture_categories', 'admin.temple-scripture-category.index', 'folder', ['admin.temple-scripture-category.*']),
                        ], ['admin.temple-scripture.*', 'admin.temple-scripture-category.*']),
                    ]),
                    $navigationGroup('merit_charity', [
                        $navigationMenu('donations_title', 'heart', [
                            $navigationLink('donations_list', 'admin.donation.index', 'list', ['admin.donation.index', 'admin.donation.detail']),
                            $navigationLink('donations_create', 'admin.donation.create', 'plus'),
                        ], ['admin.donation.*']),
                        $navigationMenu('donation_funds_title', 'cash', [
                            $navigationLink('donation_funds_list', 'admin.donation-fund.index', 'folder', ['admin.donation-fund.index', 'admin.donation-fund.detail']),
                            $navigationLink('donation_funds_create', 'admin.donation-fund.create', 'plus'),
                        ], ['admin.donation-fund.*']),
                        $navigationMenu('charity_activities_title', 'heart', [
                            $navigationLink('charity_activities_list', 'admin.charity-activity.index', 'list', ['admin.charity-activity.index', 'admin.charity-activity.detail']),
                            $navigationLink('charity_activities_create', 'admin.charity-activity.create', 'plus'),
                        ], ['admin.charity-activity.*']),
                    ]),
                    $navigationGroup('media_news', [
                        $navigationMenu('news_title', 'news', [
                            $navigationLink('news_list', 'admin.temple-news.index', 'list', ['admin.temple-news.index', 'admin.temple-news.detail']),
                            $navigationLink('news_create', 'admin.temple-news.create', 'plus'),
                            $navigationLink('news_categories', 'admin.temple-news-category.index', 'folder', ['admin.temple-news-category.*']),
                        ], ['admin.temple-news.*', 'admin.temple-news-category.*']),
                        $navigationMenu('media_title', 'media', [
                            $navigationLink('gallery_categories', 'admin.temple-gallery-category.index', 'folder', ['admin.temple-gallery-category.*']),
                            $navigationLink('galleries', 'admin.temple-gallery.index', 'list', ['admin.temple-gallery.index', 'admin.temple-gallery.detail', 'admin.temple-gallery.show']),
                            $navigationLink('gallery_create', 'admin.temple-gallery.create', 'plus'),
                        ], ['admin.temple-gallery.*', 'admin.temple-gallery-category.*']),
                        $navigationMenu('notifications_title', 'bell', [
                            $navigationLink('notifications_list', 'admin.temple-notification-campaign.index', 'list', ['admin.temple-notification-campaign.index', 'admin.temple-notification-campaign.detail']),
                            $navigationLink('notifications_create', 'admin.temple-notification-campaign.create', 'plus'),
                            $navigationLink('notification_categories', 'admin.temple-notification-category.index', 'folder', ['admin.temple-notification-category.*']),
                            $navigationLink('notification_templates', 'admin.temple-notification-template.index', 'file', ['admin.temple-notification-template.*']),
                        ], ['admin.temple-notification-campaign.*', 'admin.temple-notification-category.*', 'admin.temple-notification-template.*']),
                    ]),
                    $navigationGroup('temple_community', [
                        $navigationLink('temple_information', 'admin.temple-info.index', 'building', ['admin.temple-info.*']),
                        $navigationLink('monastics', 'admin.monastic.index', 'users', ['admin.monastic.*']),
                        $navigationMenu('abbots_title', 'users', [
                            $navigationLink('abbots_list', 'admin.temple-abbot.index', 'list', ['admin.temple-abbot.index', 'admin.temple-abbot.edit', 'admin.temple-abbot.show']),
                            $navigationLink('abbots_create', 'admin.temple-abbot.create', 'plus'),
                        ], ['admin.temple-abbot.*']),
                        $navigationLink('temple_rules', 'admin.rules.index', 'check', ['admin.rules.*']),
                        $navigationLink('buddhists', 'admin.buddhist.index', 'users', ['admin.buddhist.*']),
                        $navigationLink('email_subscribers', 'admin.email-subscriber.index', 'mail', ['admin.email-subscriber.*']),
                    ]),
                    $navigationGroup('system_management', [
                        $navigationMenu('users_title', 'users', [
                            $navigationLink('users_list', 'admin.user.list', 'list', ['admin.user.list', 'admin.user.edit']),
                            $navigationLink('users_create', 'admin.user.create', 'plus'),
                            $navigationLink('user_permissions', 'admin.user.gant', 'shield', ['admin.user.gant']),
                        ], ['admin.user.*']),
                        $navigationMenu('logs_title', 'activity', [
                            $navigationLink('activity_logs', 'admin.activity-log.index', 'list', ['admin.activity-log.*']),
                            $navigationLink('security_logs', 'admin.security-log.list', 'shield', ['admin.security-log.*']),
                        ], ['admin.activity-log.*', 'admin.security-log.*']),
                        $navigationMenu('settings_title', 'settings', [
                            $navigationLink('general_settings', 'admin.setting.index', 'settings', ['admin.setting.*']),
                            $navigationLink('policy_terms', 'admin.policy-term.index', 'file', ['admin.policy-term.*']),
                            $navigationLink('export_templates', 'admin.template-export.list', 'file', ['admin.template-export.*']),
                            $navigationLink('menu_configuration', 'admin.temple-menu.list', 'menu', ['admin.temple-menu.*']),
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
                'toast' => fn () => $request->session()->get('toast'),
            ],
        ];
    }
}
