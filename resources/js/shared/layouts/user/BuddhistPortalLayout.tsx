import { useState, type ReactNode, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientBadge } from '@/features/user/components/ui/ClientPrimitives';
import {
    CLIENT_ROUTES,
    useClientNavigation,
} from '@/features/user/context/ClientNavigationContext';
import type { ClientNavigationParams, ClientRouteKey } from '@/features/user/types';
import ClientAnnouncementBar from '@/shared/layouts/user/components/ClientAnnouncementBar';
import ClientFooter from '@/shared/layouts/user/components/ClientFooter';
import ClientHeader from '@/shared/layouts/user/components/ClientHeader';
import ClientMobileDrawer from '@/shared/layouts/user/components/ClientMobileDrawer';
import ClientSitemapDrawer from '@/shared/layouts/user/components/ClientSitemapDrawer';
import { Icon } from '@/shared/ui/icons/Icon';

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

    const handleNavClick = (
        route: ClientRouteKey,
        event?: SyntheticEvent,
        params?: ClientNavigationParams,
    ) => {
        if (event) {
            event.preventDefault();
        }
        setMobileMenuOpen(false);
        setSitemapOpen(false);
        navigate(route, params);
    };

    return (
        <div className="flex min-h-screen flex-col bg-[#faf7f2] text-stone-900 antialiased">
            <ClientAnnouncementBar onNavigate={(r) => handleNavClick(r)} />

            <ClientHeader
                activeRoute={activeRoute}
                isAuthenticated={isAuthenticated}
                getHref={getHref}
                onNavigate={handleNavClick}
                onLogout={() => {
                    setIsAuthenticated(false);
                    navigate('login');
                }}
                onOpenMobileMenu={() => setMobileMenuOpen(true)}
            />

            {/* Compact Breadcrumb / Portal Sitemap Bar */}
            <div className="border-b border-stone-200/70 bg-stone-100/60">
                <ClientContainer className="py-1.5">
                    <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div className="flex items-center gap-2 text-stone-500">
                            <span>Cổng thông tin Phật tử</span>
                            <span>/</span>
                            <ClientBadge tone="teal" variant="light">
                                {CLIENT_ROUTES[activeRoute].title}
                            </ClientBadge>
                        </div>

                        <button
                            type="button"
                            onClick={() => setSitemapOpen(true)}
                            className="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-900 ring-1 ring-amber-200 transition hover:bg-amber-100"
                        >
                            <Icon name="layout" size={13} />
                            <span>Sơ đồ trang (24)</span>
                        </button>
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
