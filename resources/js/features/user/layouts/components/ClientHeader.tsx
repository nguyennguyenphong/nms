import clsx from 'clsx';
import { useEffect, useRef, useState, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientAvatar,
    ClientBadge,
    ClientButton,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_BUDDHIST_PROFILE,
    MOCK_OPEN_REFUGE_PERIOD,
    MOCK_OPEN_VOLUNTEER_TEAMS,
    MOCK_TEMPLE_INFO,
} from '@/features/user/data/mockPortalData';
import type {
    ClientNavigationParams,
    ClientRouteKey,
} from '@/features/user/types';
import { sanitizeUrl } from '@/shared/security/safeUrl';
import { Icon } from '@/shared/ui/icons/Icon';
import type { IconName } from '@/shared/ui/icons/types';

export interface ClientMenuChild {
    route: ClientRouteKey;
    label: string;
    description?: string;
    icon?: IconName;
    conditional?: 'refuge' | 'volunteer';
}

export interface ClientMenuGroup {
    id: string;
    route: ClientRouteKey;
    label: string;
    children?: ClientMenuChild[];
}

export interface ClientNotificationItem {
    id: number;
    title: string;
    time: string;
    unread: boolean;
    route: ClientRouteKey;
    params?: ClientNavigationParams;
}

const INITIAL_NOTIFICATIONS: ClientNotificationItem[] = [
    {
        id: 1,
        title: 'Đã mở đăng ký Lễ Quy y Tam Bảo Khóa Mùa Xuân',
        time: '15 phút trước',
        unread: true,
        route: 'refuge-registration',
    },
    {
        id: 2,
        title: 'Hồ sơ tham dự Khóa tu Một Ngày An Lạc đã được duyệt',
        time: '2 giờ trước',
        unread: true,
        route: 'account',
        params: { tab: 'khoa-tu-da-dang-ky' },
    },
    {
        id: 3,
        title: 'Ban Truyền thông đã phản hồi cảm niệm của bạn',
        time: 'Hôm qua',
        unread: false,
        route: 'account',
        params: { tab: 'cac-y-kien-cua-toi' },
    },
];

const ACCOUNT_MENU_ITEMS: Array<{
    tab: string;
    label: string;
    icon: IconName;
}> = [
    { tab: 'thong-tin-ca-nhan', label: 'Thông tin cá nhân', icon: 'user' },
    {
        tab: 'the-chung-nhan-quy-y',
        label: 'Điệp Quy y Tam Bảo',
        icon: 'certificate',
    },
    {
        tab: 'khoa-tu-da-dang-ky',
        label: 'Khóa tu đã đăng ký',
        icon: 'calendarEvent',
    },
    { tab: 'lich-su-cung-duong', label: 'Lịch sử cúng dường', icon: 'cash' },
    { tab: 'hoat-dong-phung-su', label: 'Lịch phụng sự', icon: 'users' },
    {
        tab: 'cac-y-kien-cua-toi',
        label: 'Các ý kiến của tôi',
        icon: 'messageCircle',
    },
    {
        tab: 'bai-viet-yeu-thich',
        label: 'Bài lưu vào mục yêu thích',
        icon: 'heart',
    },
    {
        tab: 'mat-khau-bao-mat',
        label: 'Bảo mật & Mật khẩu',
        icon: 'shieldCheck',
    },
];

export const CLIENT_NAV_GROUPS: ClientMenuGroup[] = [
    {
        id: 'home',
        route: 'home',
        label: 'Trang chủ',
    },
    {
        id: 'temple',
        route: 'introduction',
        label: 'Tự viện',
        children: [
            {
                route: 'introduction',
                label: 'Giới thiệu Tự viện',
                description: 'Lịch sử, Viện chủ & Thanh quy',
                icon: 'building',
            },
            {
                route: 'monastic',
                label: 'Chư Tăng Ni',
                description: 'Danh bạ Tôn đức & Truyền thừa',
                icon: 'abbot',
            },
            {
                route: 'faq',
                label: 'Hỏi đáp Phật pháp',
                description: 'Giải đáp thắc mắc tu học',
                icon: 'messageCircle',
            },
        ],
    },
    {
        id: 'dharma',
        route: 'dharma-voice',
        label: 'Pháp âm & Kinh tạng',
    },
    {
        id: 'practice',
        route: 'ritual-retreat',
        label: 'Nghi lễ & Khóa tu',
        children: [
            {
                route: 'ritual-retreat',
                label: 'Lịch Nghi lễ & Khóa tu',
                description: 'Lịch khóa tu & Đại lễ sắp tới',
                icon: 'calendarEvent',
            },
            {
                route: 'refuge-registration',
                label: 'Đăng ký Quy y Tam Bảo',
                description: 'Ghi danh Thọ Tam Quy Ngũ Giới',
                icon: 'heart',
                conditional: 'refuge',
            },
            {
                route: 'volunteer-registration',
                label: 'Đăng ký Phụng sự',
                description: 'Tham gia Ban Hộ tự & Công quả',
                icon: 'users',
                conditional: 'volunteer',
            },
        ],
    },
    {
        id: 'news-gallery',
        route: 'news',
        label: 'Tin tức & Thư viện',
        children: [
            {
                route: 'news',
                label: 'Tin tức & Phật sự',
                description: 'Hoạt động đạo tràng & thiện nguyện',
                icon: 'news',
            },
            {
                route: 'gallery',
                label: 'Thư viện Hình ảnh',
                description: 'Khoảnh khắc đại lễ & thiền tập',
                icon: 'photo',
            },
        ],
    },
];

export function filterVisibleChildren(
    children: ClientMenuChild[],
    options: { isRefugeOpen: boolean; isVolunteerOpen: boolean },
): ClientMenuChild[] {
    return children.filter((child) => {
        if (child.conditional === 'refuge') return options.isRefugeOpen;
        if (child.conditional === 'volunteer') return options.isVolunteerOpen;
        return true;
    });
}

const TOP_NAV_ITEM_BASE =
    'inline-flex h-10 items-center gap-1.5 rounded-xl px-3.5 text-[14px] leading-5 font-semibold tracking-normal whitespace-nowrap transition-colors duration-150';

export default function ClientHeader({
    activeRoute,
    isAuthenticated,
    getHref,
    onNavigate,
    onLogout,
    onOpenMobileMenu,
}: {
    activeRoute: ClientRouteKey;
    isAuthenticated: boolean;
    getHref: (route: ClientRouteKey, params?: ClientNavigationParams) => string;
    onNavigate: (
        route: ClientRouteKey,
        event?: SyntheticEvent,
        params?: ClientNavigationParams,
    ) => void;
    onLogout: () => void;
    onOpenMobileMenu: () => void;
}) {
    const [openDropdown, setOpenDropdown] = useState<string | null>(null);
    const [notificationsList, setNotificationsList] = useState<
        ClientNotificationItem[]
    >(INITIAL_NOTIFICATIONS);
    const headerRef = useRef<HTMLElement | null>(null);

    const isRefugeOpen = Boolean(MOCK_OPEN_REFUGE_PERIOD?.is_open);
    const isVolunteerOpen = MOCK_OPEN_VOLUNTEER_TEAMS.length > 0;
    const unreadCount = notificationsList.filter((n) => n.unread).length;

    useEffect(() => {
        const handleKeyDown = (event: KeyboardEvent) => {
            if (event.key === 'Escape') {
                setOpenDropdown(null);
            }
        };

        const handleClickOutside = (event: MouseEvent) => {
            if (
                headerRef.current &&
                event.target instanceof Node &&
                !headerRef.current.contains(event.target)
            ) {
                setOpenDropdown(null);
            }
        };

        window.addEventListener('keydown', handleKeyDown);
        document.addEventListener('mousedown', handleClickOutside);
        return () => {
            window.removeEventListener('keydown', handleKeyDown);
            document.removeEventListener('mousedown', handleClickOutside);
        };
    }, []);

    return (
        <header
            ref={headerRef}
            className="sticky top-0 z-40 border-b border-stone-200/90 bg-white/95 shadow-2xs backdrop-blur-md"
        >
            <ClientContainer>
                <div className="flex h-16 items-center justify-between gap-3 sm:h-18">
                    <a
                        href={sanitizeUrl(getHref('home'))}
                        onClick={(e) => onNavigate('home', e)}
                        className="group flex min-w-0 items-center gap-2.5 no-underline"
                    >
                        <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-amber-200 bg-amber-50 text-amber-800 shadow-2xs transition group-hover:border-amber-300 group-hover:bg-amber-100/70">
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
                        className="hidden items-center gap-1 font-sans lg:flex"
                    >
                        {CLIENT_NAV_GROUPS.map((group) => {
                            const visibleChildren = group.children
                                ? filterVisibleChildren(group.children, {
                                      isRefugeOpen,
                                      isVolunteerOpen,
                                  })
                                : [];

                            const isActive =
                                activeRoute === group.route ||
                                (group.id === 'news-gallery' &&
                                    activeRoute === 'news-detail') ||
                                visibleChildren.some(
                                    (c) => c.route === activeRoute,
                                );

                            if (visibleChildren.length === 0) {
                                return (
                                    <a
                                        key={group.id}
                                        href={sanitizeUrl(getHref(group.route))}
                                        aria-current={
                                            isActive ? 'page' : undefined
                                        }
                                        onClick={(e) =>
                                            onNavigate(group.route, e)
                                        }
                                        className={clsx(
                                            TOP_NAV_ITEM_BASE,
                                            isActive
                                                ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200/80'
                                                : 'text-stone-700 hover:bg-stone-100/80 hover:text-stone-950',
                                        )}
                                    >
                                        <span className="text-[14px] leading-5 font-semibold">
                                            {group.label}
                                        </span>
                                    </a>
                                );
                            }

                            const isOpen = openDropdown === group.id;

                            return (
                                <div
                                    key={group.id}
                                    className="relative"
                                    onMouseEnter={() =>
                                        setOpenDropdown(group.id)
                                    }
                                    onMouseLeave={() => setOpenDropdown(null)}
                                >
                                    <button
                                        type="button"
                                        aria-expanded={isOpen}
                                        aria-haspopup="menu"
                                        onClick={() =>
                                            setOpenDropdown(
                                                isOpen ? null : group.id,
                                            )
                                        }
                                        className={clsx(
                                            TOP_NAV_ITEM_BASE,
                                            'cursor-pointer',
                                            isActive || isOpen
                                                ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200/80'
                                                : 'text-stone-700 hover:bg-stone-100/80 hover:text-stone-950',
                                        )}
                                    >
                                        <span className="text-[14px] leading-5 font-semibold">
                                            {group.label}
                                        </span>
                                        <span
                                            className={clsx(
                                                'inline-flex items-center justify-center transition-transform duration-200 ease-out',
                                                isOpen
                                                    ? 'rotate-180 text-amber-800'
                                                    : 'rotate-0 text-stone-400',
                                            )}
                                        >
                                            <Icon name="chevronDown" size={15} />
                                        </span>
                                    </button>

                                    <div
                                        role="menu"
                                        className={clsx(
                                            'absolute top-full left-0 z-50 w-80 pt-2 transition-all duration-150 ease-out',
                                            isOpen
                                                ? 'pointer-events-auto translate-y-0 opacity-100'
                                                : 'pointer-events-none translate-y-1 opacity-0',
                                        )}
                                    >
                                        <div className="rounded-2xl border border-stone-200/90 bg-white p-2 shadow-xl ring-1 ring-black/5">
                                            {visibleChildren.map((child) => {
                                                const childActive =
                                                    activeRoute === child.route;
                                                return (
                                                    <a
                                                        key={child.route}
                                                        role="menuitem"
                                                        href={sanitizeUrl(
                                                            getHref(
                                                                child.route,
                                                            ),
                                                        )}
                                                        onClick={(e) => {
                                                            setOpenDropdown(
                                                                null,
                                                            );
                                                            onNavigate(
                                                                child.route,
                                                                e,
                                                            );
                                                        }}
                                                        className={clsx(
                                                            'group/item flex items-start gap-3 rounded-xl px-3 py-2.5 text-left transition-colors duration-150',
                                                            childActive
                                                                ? 'bg-amber-50/90 text-amber-950 ring-1 ring-amber-200/70'
                                                                : 'text-stone-700 hover:bg-amber-50/50 hover:text-stone-950',
                                                        )}
                                                    >
                                                        {child.icon && (
                                                            <span
                                                                className={clsx(
                                                                    'mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors',
                                                                    childActive
                                                                        ? 'bg-amber-700 text-white'
                                                                        : 'bg-amber-50 text-amber-800 group-hover/item:bg-amber-100',
                                                                )}
                                                            >
                                                                <Icon
                                                                    name={
                                                                        child.icon
                                                                    }
                                                                    size={17}
                                                                />
                                                            </span>
                                                        )}
                                                        <span className="min-w-0 flex-1">
                                                            <span className="flex items-center justify-between gap-2">
                                                                <span className="truncate text-sm font-semibold">
                                                                    {child.label}
                                                                </span>
                                                                {child.conditional && (
                                                                    <ClientBadge
                                                                        tone="teal"
                                                                        variant="light"
                                                                    >
                                                                        Đang mở
                                                                    </ClientBadge>
                                                                )}
                                                            </span>
                                                            {child.description && (
                                                                <span className="mt-0.5 block text-xs text-stone-500">
                                                                    {
                                                                        child.description
                                                                    }
                                                                </span>
                                                            )}
                                                        </span>
                                                    </a>
                                                );
                                            })}
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </nav>

                    <div className="flex items-center gap-1.5">
                        <button
                            type="button"
                            onClick={() => onNavigate('search')}
                            aria-label="Tìm kiếm toàn trang"
                            title="Tìm kiếm toàn trang"
                            className="inline-flex h-10 w-10 items-center justify-center rounded-xl text-stone-600 transition hover:bg-stone-100 hover:text-stone-900"
                        >
                            <Icon name="search" size={18} />
                        </button>

                        <div
                            className="relative hidden sm:block"
                            onMouseEnter={() =>
                                setOpenDropdown('notifications')
                            }
                            onMouseLeave={() => setOpenDropdown(null)}
                        >
                            <button
                                type="button"
                                aria-label="Thông báo Phật sự"
                                aria-expanded={openDropdown === 'notifications'}
                                aria-haspopup="menu"
                                onClick={() =>
                                    setOpenDropdown(
                                        openDropdown === 'notifications'
                                            ? null
                                            : 'notifications',
                                    )
                                }
                                className={clsx(
                                    'relative inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl transition-colors',
                                    openDropdown === 'notifications'
                                        ? 'bg-amber-50 text-amber-900 ring-1 ring-amber-200/80'
                                        : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900',
                                )}
                            >
                                <Icon name="bell" size={18} />
                                {unreadCount > 0 && (
                                    <span className="absolute top-1.5 right-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                                        {unreadCount}
                                    </span>
                                )}
                            </button>

                            <div
                                role="menu"
                                className={clsx(
                                    'absolute top-full right-0 z-50 w-84 pt-2 transition-all duration-150 ease-out',
                                    openDropdown === 'notifications'
                                        ? 'pointer-events-auto translate-y-0 opacity-100'
                                        : 'pointer-events-none translate-y-1 opacity-0',
                                )}
                            >
                                <div className="rounded-2xl border border-stone-200/90 bg-white p-2 shadow-xl ring-1 ring-black/5">
                                    <div className="flex items-center justify-between px-3 py-2">
                                        <span className="text-sm font-bold text-stone-900">
                                            Thông báo Phật sự
                                        </span>
                                        {unreadCount > 0 && (
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setNotificationsList(
                                                        (prev) =>
                                                            prev.map((n) => ({
                                                                ...n,
                                                                unread: false,
                                                            })),
                                                    )
                                                }
                                                className="text-xs! font-semibold text-amber-800 hover:underline"
                                            >
                                                Đánh dấu đã đọc
                                            </button>
                                        )}
                                    </div>
                                    <div className="divide-y divide-stone-100">
                                        {notificationsList.map((notif) => (
                                            <button
                                                key={notif.id}
                                                type="button"
                                                role="menuitem"
                                                onClick={() => {
                                                    setNotificationsList(
                                                        (prev) =>
                                                            prev.map((n) =>
                                                                n.id ===
                                                                notif.id
                                                                    ? {
                                                                          ...n,
                                                                          unread: false,
                                                                      }
                                                                    : n,
                                                            ),
                                                    );
                                                    setOpenDropdown(null);
                                                    onNavigate(
                                                        notif.route,
                                                        undefined,
                                                        notif.params,
                                                    );
                                                }}
                                                className={clsx(
                                                    'flex w-full items-start gap-2.5 rounded-xl px-3 py-2.5 text-left transition hover:bg-amber-50/60',
                                                    notif.unread &&
                                                        'bg-amber-50/40',
                                                )}
                                            >
                                                <span
                                                    className={clsx(
                                                        'mt-1.5 h-2 w-2 shrink-0 rounded-full',
                                                        notif.unread
                                                            ? 'bg-amber-600'
                                                            : 'bg-stone-300',
                                                    )}
                                                />
                                                <span className="min-w-0 flex-1">
                                                    <span className="block text-xs font-semibold text-stone-900">
                                                        {notif.title}
                                                    </span>
                                                    <span className="mt-0.5 block text-[11px] text-stone-500">
                                                        {notif.time}
                                                    </span>
                                                </span>
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="hidden sm:block">
                            {isAuthenticated ? (
                                <div
                                    className="relative"
                                    onMouseEnter={() =>
                                        setOpenDropdown('account')
                                    }
                                    onMouseLeave={() => setOpenDropdown(null)}
                                >
                                    <button
                                        type="button"
                                        aria-expanded={
                                            openDropdown === 'account'
                                        }
                                        aria-haspopup="menu"
                                        aria-label={`Tài khoản ${MOCK_BUDDHIST_PROFILE.dharma_name}`}
                                        onClick={() =>
                                            setOpenDropdown(
                                                openDropdown === 'account'
                                                    ? null
                                                    : 'account',
                                            )
                                        }
                                        className={clsx(
                                            'inline-flex h-10 cursor-pointer items-center gap-2 rounded-full border px-2.5 text-[14px] leading-5 font-semibold transition',
                                            openDropdown === 'account' ||
                                                activeRoute === 'account'
                                                ? 'border-amber-300 bg-amber-50 text-amber-950'
                                                : 'border-stone-200 bg-stone-50 text-stone-800 hover:border-amber-300 hover:bg-amber-50/50',
                                        )}
                                    >
                                        <ClientAvatar
                                            size={26}
                                            label={
                                                MOCK_BUDDHIST_PROFILE.dharma_name
                                            }
                                        >
                                            DT
                                        </ClientAvatar>
                                        <span className="max-w-28 truncate">
                                            {MOCK_BUDDHIST_PROFILE.dharma_name}
                                        </span>
                                        <span
                                            className={clsx(
                                                'inline-flex items-center justify-center transition-transform duration-200 ease-out',
                                                openDropdown === 'account'
                                                    ? 'rotate-180 text-amber-800'
                                                    : 'rotate-0 text-stone-400',
                                            )}
                                        >
                                            <Icon name="chevronDown" size={14} />
                                        </span>
                                    </button>

                                    <div
                                        role="menu"
                                        className={clsx(
                                            'absolute top-full right-0 z-50 w-72 pt-2 transition-all duration-150 ease-out',
                                            openDropdown === 'account'
                                                ? 'pointer-events-auto translate-y-0 opacity-100'
                                                : 'pointer-events-none translate-y-1 opacity-0',
                                        )}
                                    >
                                        <div className="rounded-2xl border border-stone-200/90 bg-white p-2 shadow-xl ring-1 ring-black/5">
                                            <div className="mb-1.5 rounded-xl bg-amber-50/60 px-3 py-2.5">
                                                <div className="text-sm font-bold text-stone-900">
                                                    {
                                                        MOCK_BUDDHIST_PROFILE.full_name
                                                    }
                                                </div>
                                                <div className="text-xs font-medium text-amber-900">
                                                    Pháp danh:{' '}
                                                    {
                                                        MOCK_BUDDHIST_PROFILE.dharma_name
                                                    }
                                                </div>
                                            </div>

                                            <div className="space-y-0.5">
                                                {ACCOUNT_MENU_ITEMS.map(
                                                    (item) => (
                                                        <button
                                                            key={item.tab}
                                                            type="button"
                                                            role="menuitem"
                                                            onClick={() => {
                                                                setOpenDropdown(
                                                                    null,
                                                                );
                                                                onNavigate(
                                                                    'account',
                                                                    undefined,
                                                                    {
                                                                        tab: item.tab,
                                                                    },
                                                                );
                                                            }}
                                                            className="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm font-medium text-stone-700 transition hover:bg-amber-50/60 hover:text-amber-950"
                                                        >
                                                            <Icon
                                                                name={item.icon}
                                                                size={16}
                                                            />
                                                            <span>
                                                                {item.label}
                                                            </span>
                                                        </button>
                                                    ),
                                                )}
                                            </div>

                                            <hr className="my-1.5 border-stone-100" />

                                            <button
                                                type="button"
                                                role="menuitem"
                                                onClick={() => {
                                                    setOpenDropdown(null);
                                                    onLogout();
                                                }}
                                                className="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
                                            >
                                                <Icon name="logout" size={16} />
                                                <span>Đăng xuất</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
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
                            className="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-900 ring-1 ring-amber-200/80 transition hover:bg-amber-100 lg:hidden"
                        >
                            <Icon name="menu" size={20} />
                        </button>
                    </div>
                </div>
            </ClientContainer>
        </header>
    );
}
