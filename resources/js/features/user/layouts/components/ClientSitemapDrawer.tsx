import clsx from 'clsx';

import ClientDrawer from '@/features/user/components/ui/ClientDrawer';
import { ClientButton } from '@/features/user/components/ui/ClientPrimitives';
import { CLIENT_ROUTES } from '@/features/user/context/ClientNavigationContext';
import type { ClientRouteKey } from '@/features/user/types';

const PREVIEW_GROUPS: Array<{
    title: string;
    routes: ClientRouteKey[];
}> = [
    {
        title: 'Trang chính & Thông tin Tự viện',
        routes: [
            'home',
            'introduction',
            'news',
            'news-detail',
            'monastic',
            'search',
        ],
    },
    {
        title: 'Tu học, Nghi lễ & Phụng sự',
        routes: [
            'dharma-voice',
            'ritual-retreat',
            'refuge-registration',
            'volunteer-registration',
        ],
    },
    {
        title: 'Cộng đồng & Minh bạch Công đức',
        routes: ['donation', 'gallery', 'faq'],
    },
    {
        title: 'Tài khoản Phật tử & Xác thực',
        routes: [
            'account',
            'login',
            'register',
            'forgot-password',
            'verify-otp',
            'reset-password',
        ],
    },
    {
        title: 'Pháp lý & Trang lỗi Hệ thống',
        routes: ['privacy', 'terms', 'error-404', 'error-403', 'error-500'],
    },
];

export default function ClientSitemapDrawer({
    opened,
    onClose,
    activeRoute,
    isAuthenticated,
    onToggleAuth,
    onNavigate,
}: {
    opened: boolean;
    onClose: () => void;
    activeRoute: ClientRouteKey;
    isAuthenticated: boolean;
    onToggleAuth: () => void;
    onNavigate: (route: ClientRouteKey) => void;
}) {
    return (
        <ClientDrawer
            opened={opened}
            onClose={onClose}
            title="Sơ đồ Cổng Thông Tin Phật Tử"
            position="left"
            size="md"
        >
            <div className="space-y-5">
                <div className="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50/70 p-3.5">
                    <div>
                        <div className="text-sm font-semibold text-stone-900">
                            Trạng thái Demo Tài khoản
                        </div>
                        <div className="text-xs text-stone-600">
                            Chuyển đổi để xem giao diện đã đăng nhập hoặc khách.
                        </div>
                    </div>
                    <ClientButton
                        size="xs"
                        variant={isAuthenticated ? 'primary' : 'outline'}
                        onClick={onToggleAuth}
                    >
                        {isAuthenticated
                            ? 'Đã đăng nhập (Diệu Tâm)'
                            : 'Khách vãng lai'}
                    </ClientButton>
                </div>

                {PREVIEW_GROUPS.map((group) => (
                    <div key={group.title}>
                        <h3 className="mb-2 text-xs font-bold tracking-wider text-stone-500 uppercase">
                            {group.title}
                        </h3>
                        <div className="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                            {group.routes.map((routeKey) => {
                                const meta = CLIENT_ROUTES[routeKey];
                                const isCurrent = activeRoute === routeKey;
                                return (
                                    <button
                                        key={routeKey}
                                        type="button"
                                        aria-current={
                                            isCurrent ? 'page' : undefined
                                        }
                                        onClick={() => onNavigate(routeKey)}
                                        className={clsx(
                                            'flex items-center justify-between rounded-xl border px-3 py-2 text-left text-xs font-medium transition',
                                            isCurrent
                                                ? 'border-amber-400 bg-amber-50 text-amber-950'
                                                : 'border-stone-200 bg-white text-stone-700 hover:border-amber-300 hover:bg-amber-50/30',
                                        )}
                                    >
                                        <span className="truncate">
                                            {meta.title}
                                        </span>
                                        <span className="ml-2 shrink-0 text-[10px] text-stone-400">
                                            {meta.path}
                                        </span>
                                    </button>
                                );
                            })}
                        </div>
                    </div>
                ))}
            </div>
        </ClientDrawer>
    );
}
