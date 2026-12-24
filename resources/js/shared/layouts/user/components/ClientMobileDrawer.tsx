import clsx from 'clsx';
import { useState, type SyntheticEvent } from 'react';

import ClientDrawer from '@/features/user/components/ui/ClientDrawer';
import {
    ClientButton,
    ClientDivider,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_BUDDHIST_PROFILE } from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { PRIMARY_NAV_ITEMS } from '@/shared/layouts/user/components/ClientHeader';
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
                <form onSubmit={handleSearchSubmit} className="flex gap-2">
                    <input
                        type="search"
                        value={quickSearch}
                        onChange={(e) => setQuickSearch(e.currentTarget.value)}
                        placeholder="Tìm kiếm kinh sách, tin tức..."
                        className="flex-1 rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none"
                    />
                    <ClientButton type="submit" size="sm">
                        Tìm
                    </ClientButton>
                </form>

                <div className="space-y-1">
                    {PRIMARY_NAV_ITEMS.map((item) => (
                        <button
                            key={item.route}
                            type="button"
                            onClick={() => onNavigate(item.route)}
                            className={clsx(
                                'flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left text-sm font-medium transition',
                                activeRoute === item.route
                                    ? 'bg-amber-50 text-amber-900'
                                    : 'text-stone-700 hover:bg-stone-100',
                            )}
                        >
                            <span>{item.label}</span>
                            <Icon name="arrowRight" size={16} />
                        </button>
                    ))}
                </div>

                <ClientDivider />

                <div className="space-y-2">
                    <ClientButton
                        variant="primary"
                        fullWidth
                        onClick={() => onNavigate('refuge-registration')}
                    >
                        Đăng ký Quy y Tam Bảo
                    </ClientButton>
                    <ClientButton
                        variant="soft"
                        fullWidth
                        onClick={() => onNavigate('volunteer-registration')}
                    >
                        Đăng ký Phụng sự / Tình nguyện
                    </ClientButton>
                    {isAuthenticated ? (
                        <ClientButton
                            variant="outline"
                            fullWidth
                            onClick={() => onNavigate('account')}
                        >
                            Tài khoản Phật tử ({MOCK_BUDDHIST_PROFILE.dharma_name})
                        </ClientButton>
                    ) : (
                        <ClientButton
                            variant="outline"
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
