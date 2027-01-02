import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useUser } from '@/features/admin/user/hooks';
import type { UserIndexPageProps } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const UserStats = lazy(
    () => import('@/features/admin/user/components/UserStats'),
);

const UserTable = lazy(
    () => import('@/features/admin/user/components/UserTable'),
);

export default function IndexPage({
    users,
    totalUsers,
    totalActive,
    totalInactive,
    totalLocked,
    filters,
    urls,
}: UserIndexPageProps) {
    const { locale } = usePage().props;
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
    } = useUser({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.userTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.userTitle')}
                    description={t('pageHeader.userDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.users') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <UserStats
                        locale={locale}
                        totalUsers={totalUsers}
                        totalActive={totalActive}
                        totalInactive={totalInactive}
                        totalLocked={totalLocked}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <UserTable
                            users={users}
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
