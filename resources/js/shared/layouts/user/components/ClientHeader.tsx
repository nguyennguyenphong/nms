import clsx from 'clsx';
import type { SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientButton,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_BUDDHIST_PROFILE,
    MOCK_TEMPLE_INFO,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

export const PRIMARY_NAV_ITEMS: Array<{ route: ClientRouteKey; label: string }> = [
    { route: 'home', label: 'Trang chủ' },
    { route: 'introduction', label: 'Giới thiệu' },
    { route: 'news', label: 'Tin tức & Phật sự' },
    { route: 'dharma-voice', label: 'Pháp âm & Kinh sách' },
    { route: 'ritual-retreat', label: 'Nghi lễ & Khóa tu' },
    { route: 'monastic', label: 'Chư Tăng Ni' },
    { route: 'donation', label: 'Cúng dường' },
    { route: 'gallery', label: 'Thư viện' },
    { route: 'faq', label: 'Hỏi đáp' },
];

export default function ClientHeader({
    activeRoute,
    isAuthenticated,
    getHref,
    onNavigate,
    onOpenMobileMenu,
}: {
    activeRoute: ClientRouteKey;
    isAuthenticated: boolean;
    getHref: (route: ClientRouteKey) => string;
    onNavigate: (route: ClientRouteKey, event?: SyntheticEvent) => void;
    onOpenMobileMenu: () => void;
}) {
    return (
        <header className="sticky top-0 z-40 border-b border-stone-200/90 bg-white/95 backdrop-blur-md">
            <ClientContainer>
                <div className="flex h-16 items-center justify-between gap-3 sm:h-18">
                    <a
                        href={getHref('home')}
                        onClick={(e) => onNavigate('home', e)}
                        className="flex min-w-0 items-center gap-2.5 no-underline"
                    >
                        <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-amber-800 shadow-2xs">
                            <ClientLotusEmblem className="h-6 w-6" />
                        </div>
                        <div className="min-w-0">
                            <div className="truncate text-sm font-bold tracking-tight text-stone-900 sm:text-base">
                                {MOCK_TEMPLE_INFO.name}
                            </div>
                            <div className="hidden truncate text-[11px] font-medium text-amber-800/90 sm:block">
                                {MOCK_TEMPLE_INFO.orientation_slogan}
                            </div>
                        </div>
                    </a>

                    <nav
                        aria-label="Điều hướng chính"
                        className="hidden items-center gap-1 xl:flex"
                    >
                        {PRIMARY_NAV_ITEMS.map((item) => {
                            const isActive =
                                activeRoute === item.route ||
                                (item.route === 'news' &&
                                    activeRoute === 'news-detail');
                            return (
                                <a
                                    key={item.route}
                                    href={getHref(item.route)}
                                    onClick={(e) => onNavigate(item.route, e)}
                                    className={clsx(
                                        'rounded-lg px-2.5 py-1.5 text-sm font-medium whitespace-nowrap transition-colors',
                                        isActive
                                            ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200/80'
                                            : 'text-stone-700 hover:bg-stone-100 hover:text-stone-950',
                                    )}
                                >
                                    {item.label}
                                </a>
                            );
                        })}
                    </nav>

                    <div className="flex items-center gap-2">
                        <button
                            type="button"
                            onClick={() => onNavigate('search')}
                            aria-label="Tìm kiếm toàn trang"
                            className="inline-flex h-9 w-9 items-center justify-center rounded-xl text-stone-600 transition hover:bg-stone-100 hover:text-stone-900"
                        >
                            <Icon name="search" size={18} />
                        </button>

                        <div className="hidden items-center gap-2 sm:flex">
                            <ClientButton
                                variant="soft"
                                size="xs"
                                onClick={() => onNavigate('refuge-registration')}
                            >
                                Quy y Tam Bảo
                            </ClientButton>

                            {isAuthenticated ? (
                                <button
                                    type="button"
                                    onClick={() => onNavigate('account')}
                                    className="flex items-center gap-2 rounded-full border border-stone-200 bg-stone-50 py-1 pr-3 pl-1 text-left transition hover:border-amber-300 hover:bg-amber-50/50"
                                >
                                    <ClientAvatar size={28}>DT</ClientAvatar>
                                    <span className="max-w-28 truncate text-xs font-semibold text-stone-800">
                                        {MOCK_BUDDHIST_PROFILE.dharma_name}
                                    </span>
                                </button>
                            ) : (
                                <ClientButton
                                    variant="primary"
                                    size="xs"
                                    onClick={() => onNavigate('login')}
                                >
                                    Đăng nhập
                                </ClientButton>
                            )}
                        </div>

                        <button
                            type="button"
                            onClick={onOpenMobileMenu}
                            aria-label="Mở menu điều hướng"
                            className="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-900 ring-1 ring-amber-200/80 transition hover:bg-amber-100 xl:hidden"
                        >
                            <Icon name="menu" size={20} />
                        </button>
                    </div>
                </div>
            </ClientContainer>
        </header>
    );
}
