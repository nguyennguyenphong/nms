import clsx from 'clsx';
import { useState, type ReactNode, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientBadge } from '@/features/user/components/ui/ClientPrimitives';
import {
    CLIENT_ROUTES,
    useClientNavigation,
} from '@/features/user/context/ClientNavigationContext';
import type { ClientRouteKey } from '@/features/user/types';
import ClientAnnouncementBar from '@/shared/layouts/user/components/ClientAnnouncementBar';
import ClientFooter from '@/shared/layouts/user/components/ClientFooter';
import ClientHeader from '@/shared/layouts/user/components/ClientHeader';
import ClientMobileDrawer from '@/shared/layouts/user/components/ClientMobileDrawer';
import ClientSitemapDrawer from '@/shared/layouts/user/components/ClientSitemapDrawer';
import { Icon } from '@/shared/ui/icons/Icon';

const QUICK_PRACTICE_LINKS: Array<{ route: ClientRouteKey; label: string }> = [
    { route: 'refuge-registration', label: 'Đăng ký Quy y Tam Bảo' },
    { route: 'volunteer-registration', label: 'Đăng ký Phụng sự' },
    { route: 'account', label: 'Tài khoản Phật tử' },
];

export default function BuddhistPortalLayout({
    children,
}: {
    children: ReactNode;
}) {
    const {
        activeRoute,
        navigate,
        getHref,
        isAuthenticated,
        setIsAuthenticated,
    } = useClientNavigation();

    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [sitemapOpen, setSitemapOpen] = useState(false);

    const handleNavClick = (route: ClientRouteKey, event?: SyntheticEvent) => {
        if (event) {
            event.preventDefault();
        }
        setMobileMenuOpen(false);
        setSitemapOpen(false);
        navigate(route);
    };

    return (
        <div className="flex min-h-screen flex-col bg-[#faf7f2] text-stone-900 antialiased">
            <ClientAnnouncementBar onNavigate={(r) => handleNavClick(r)} />

            <ClientHeader
                activeRoute={activeRoute}
                isAuthenticated={isAuthenticated}
                getHref={getHref}
                onNavigate={handleNavClick}
                onOpenMobileMenu={() => setMobileMenuOpen(true)}
            />

            {/* Quick Sub-bar */}
            <div className="border-b border-stone-200/70 bg-stone-100/70">
                <ClientContainer className="py-1.5">
                    <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div className="flex flex-wrap items-center gap-2">
                            <span className="font-medium text-stone-500">
                                Truy cập nhanh:
                            </span>
                            {QUICK_PRACTICE_LINKS.map((item) => (
                                <button
                                    key={item.route}
                                    type="button"
                                    onClick={() => handleNavClick(item.route)}
                                    className={clsx(
                                        'rounded-lg px-2.5 py-0.5 font-medium transition',
                                        activeRoute === item.route
                                            ? 'bg-amber-700 text-white'
                                            : 'bg-white text-stone-700 ring-1 ring-stone-200 hover:text-amber-900',
                                    )}
                                >
                                    {item.label}
                                </button>
                            ))}
                        </div>

                        <div className="flex items-center gap-2">
                            <ClientBadge tone="teal" variant="light">
                                {CLIENT_ROUTES[activeRoute].title}
                            </ClientBadge>
                            <button
                                type="button"
                                onClick={() => setSitemapOpen(true)}
                                className="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-900 ring-1 ring-amber-200 transition hover:bg-amber-100"
                            >
                                <Icon name="layout" size={13} />
                                <span>Tất cả trang (24)</span>
                            </button>
                        </div>
                    </div>
                </ClientContainer>
            </div>

            <main className="flex-1 py-6 sm:py-8">{children}</main>

            <ClientFooter getHref={getHref} onNavigate={handleNavClick} />

            <ClientMobileDrawer
                opened={mobileMenuOpen}
                onClose={() => setMobileMenuOpen(false)}
                activeRoute={activeRoute}
                isAuthenticated={isAuthenticated}
                onNavigate={(r) => handleNavClick(r)}
                onSearch={(q) => {
                    setMobileMenuOpen(false);
                    navigate('search', { q: q || undefined });
                }}
            />

            <ClientSitemapDrawer
                opened={sitemapOpen}
                onClose={() => setSitemapOpen(false)}
                activeRoute={activeRoute}
                isAuthenticated={isAuthenticated}
                onToggleAuth={() => setIsAuthenticated(!isAuthenticated)}
                onNavigate={(r) => handleNavClick(r)}
            />
        </div>
    );
}
