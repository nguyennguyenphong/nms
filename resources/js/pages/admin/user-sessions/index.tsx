import { lazy } from 'react';

import { useUserSession } from '@/features/admin/user-sessions/hooks';
import type { UserSessionIndexProps } from '@/features/admin/user-sessions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader, SectionCard } from '@/shared/ui';

const UserSessionStats = lazy(
    () =>
        import('@/features/admin/user-sessions/components/UserSessionStats'),
);

const UserSessionTable = lazy(
    () =>
        import('@/features/admin/user-sessions/components/UserSessionTable'),
);

export default function UserSessionIndex({
    items,
    filters,
    stats,
    urls,
}: UserSessionIndexProps) {
    const { t } = useTranslation();
    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useUserSession({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.userSessionsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.userSessionsTitle')}
                    description={t('pageHeader.userSessionsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.userSessions') },
                    ]}
                />

                <LazySection height={104}>
                    <UserSessionStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <UserSessionTable
                            items={items}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
