import { useState, type ReactNode, type SyntheticEvent } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { ClientBadge } from '@/features/user/components/ui/ClientPrimitives';
import {
    CLIENT_ROUTES,
    useClientNavigation,
} from '@/features/user/context/ClientNavigationContext';
import ClientAnnouncementBar from '@/features/user/layouts/components/ClientAnnouncementBar';
import ClientFooter from '@/features/user/layouts/components/ClientFooter';
import ClientHeader from '@/features/user/layouts/components/ClientHeader';
import ClientMobileDrawer from '@/features/user/layouts/components/ClientMobileDrawer';
import ClientSitemapDrawer from '@/features/user/layouts/components/ClientSitemapDrawer';
import type {
    ClientNavigationParams,
    ClientRouteKey,
} from '@/features/user/types';
import { Icon } from '@/shared/ui/icons/Icon';
import SkipToContent from '@/shared/ui/navigation/SkipToContent';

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
            <SkipToContent targetId="main-content" />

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

            <nav
                aria-label="Đường dẫn trang"
                className="border-b border-stone-200/70 bg-stone-100/60"
            >
                <ClientContainer className="py-1.5">
                    <div className="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div className="flex items-center gap-2 text-stone-500">
                            <span>Cổng thông tin Phật tử</span>
                            <span aria-hidden="true">/</span>
                            <ClientBadge tone="teal" variant="light">
                                {CLIENT_ROUTES[activeRoute].title}
                            </ClientBadge>
                        </div>

                        <button
                            type="button"
                            onClick={() => setSitemapOpen(true)}
                            aria-label="Mở sơ đồ trang cổng thông tin"
                            className="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2.5 py-0.5 font-semibold text-amber-900 ring-1 ring-amber-200 transition hover:bg-amber-100"
                        >
                            <Icon name="layout" size={13} />
                            <span>Sơ đồ trang (24)</span>
                        </button>
                    </div>
                </ClientContainer>
            </nav>

            <main
                id="main-content"
                tabIndex={-1}
                className="flex-1 py-6 focus:outline-none sm:py-8"
            >
                {children}
            </main>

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
