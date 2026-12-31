import clsx from 'clsx';
import { useState, type SyntheticEvent } from 'react';

import ClientDrawer from '@/features/user/components/ui/ClientDrawer';
import {
    ClientBadge,
    ClientButton,
    ClientDivider,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_BUDDHIST_PROFILE,
    MOCK_OPEN_REFUGE_PERIOD,
    MOCK_OPEN_VOLUNTEER_TEAMS,
} from '@/features/user/data/mockPortalData';
import {
    CLIENT_NAV_GROUPS,
    filterVisibleChildren,
} from '@/features/user/layouts/components/ClientHeader';
import type { ClientRouteKey } from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ClientMobileDrawer({
    opened,
    onClose,
    activeRoute,
    isAuthenticated,
    onNavigate,
    onSearch,
}: {
    opened: boolean;
    onClose: () => void;
    activeRoute: ClientRouteKey;
    isAuthenticated: boolean;
    onNavigate: (route: ClientRouteKey) => void;
    onSearch: (q: string) => void;
}) {
    const [quickSearch, setQuickSearch] = useState('');
    const [expandedGroupId, setExpandedGroupId] = useState<string | null>(
        'practice',
    );

    const isRefugeOpen = Boolean(MOCK_OPEN_REFUGE_PERIOD?.is_open);
    const isVolunteerOpen = MOCK_OPEN_VOLUNTEER_TEAMS.length > 0;

    const handleSearchSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        onSearch(quickSearch.trim());
    };

    return (
        <ClientDrawer
            opened={opened}
            onClose={onClose}
            title="Danh mục Phật sự"
            position="right"
            size="xs"
        >
            <div className="space-y-4">
                <form
                    role="search"
                    onSubmit={handleSearchSubmit}
                    className="flex gap-2"
                >
                    <input
                        type="search"
                        value={quickSearch}
                        onChange={(e) => setQuickSearch(e.currentTarget.value)}
                        aria-label="Tìm kiếm kinh sách, tin tức"
                        placeholder="Tìm kiếm kinh sách, tin tức..."
                        className="flex-1 rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                    />
                    <ClientButton type="submit" size="sm">
                        Tìm
                    </ClientButton>
                </form>

                <nav
                    aria-label="Điều hướng di động"
                    className="space-y-1.5"
                >
                    {CLIENT_NAV_GROUPS.map((group) => {
                        const visibleChildren = group.children
                            ? filterVisibleChildren(group.children, {
                                  isRefugeOpen,
                                  isVolunteerOpen,
                              })
                            : [];

                        if (visibleChildren.length === 0) {
                            return (
                                <button
                                    key={group.id}
                                    type="button"
                                    aria-current={
                                        activeRoute === group.route
                                            ? 'page'
                                            : undefined
                                    }
                                    onClick={() => onNavigate(group.route)}
                                    className={clsx(
                                        'flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm font-semibold transition',
                                        activeRoute === group.route
                                            ? 'bg-amber-50 text-amber-900'
                                            : 'text-stone-800 hover:bg-stone-100',
                                    )}
                                >
                                    <span>{group.label}</span>
                                    <Icon name="arrowRight" size={16} />
                                </button>
                            );
                        }

                        const isExpanded = expandedGroupId === group.id;

                        return (
                            <div
                                key={group.id}
                                className="rounded-xl border border-stone-200/70 bg-stone-50/50"
                            >
                                <button
                                    type="button"
                                    aria-expanded={isExpanded}
                                    onClick={() =>
                                        setExpandedGroupId(
                                            isExpanded ? null : group.id,
                                        )
                                    }
                                    className="flex w-full items-center justify-between px-3 py-2.5 text-left text-sm font-semibold text-stone-800"
                                >
                                    <span>{group.label}</span>
                                    <span
                                        className={clsx(
                                            'inline-flex transition-transform duration-200',
                                            isExpanded
                                                ? 'rotate-180 text-amber-800'
                                                : 'rotate-0 text-stone-400',
                                        )}
                                    >
                                        <Icon name="chevronDown" size={16} />
                                    </span>
                                </button>

                                {isExpanded && (
                                    <div className="space-y-1 border-t border-stone-200/60 p-1.5">
                                        {visibleChildren.map((child) => (
                                            <button
                                                key={child.route}
                                                type="button"
                                                aria-current={
                                                    activeRoute === child.route
                                                        ? 'page'
                                                        : undefined
                                                }
                                                onClick={() =>
                                                    onNavigate(child.route)
                                                }
                                                className={clsx(
                                                    'flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-left text-xs font-medium transition',
                                                    activeRoute === child.route
                                                        ? 'bg-amber-100/70 text-amber-950'
                                                        : 'text-stone-700 hover:bg-white',
                                                )}
                                            >
                                                <span className="flex items-center gap-2">
                                                    <span>{child.label}</span>
                                                    {child.conditional && (
                                                        <ClientBadge
                                                            tone="teal"
                                                            variant="light"
                                                        >
                                                            Mở
                                                        </ClientBadge>
                                                    )}
                                                </span>
                                                <Icon
                                                    name="arrowRight"
                                                    size={14}
                                                />
                                            </button>
                                        ))}
                                    </div>
                                )}
                            </div>
                        );
                    })}
                </nav>

                <ClientDivider />

                <div className="space-y-2">
                    {isAuthenticated ? (
                        <ClientButton
                            variant="primary"
                            fullWidth
                            onClick={() => onNavigate('account')}
                        >
                            Tài khoản Phật tử (
                            {MOCK_BUDDHIST_PROFILE.dharma_name})
                        </ClientButton>
                    ) : (
                        <ClientButton
                            variant="primary"
                            fullWidth
                            onClick={() => onNavigate('login')}
                        >
                            Đăng nhập / Đăng ký
                        </ClientButton>
                    )}
                </div>
            </div>
        </ClientDrawer>
    );
}
