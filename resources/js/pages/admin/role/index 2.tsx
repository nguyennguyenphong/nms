import { router, usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import CategoryStatsGrid from '@/features/admin/shared/category/CategoryStatsGrid';
import { useRole } from '@/features/admin/role/hooks/useRole';
import type { RoleIndexPageProps } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleTable = lazy(() => import('@/features/admin/role/components/RoleTable'));

export default function RoleIndex({
    roles,
    filters,
    totalRoles,
    activeRoles,
    inactiveRoles,
    systemRoles,
    urls,
}: RoleIndexPageProps) {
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
    } = useRole({
        indexUrl: urls.list,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.roleTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleTitle')}
                    description={t('pageHeader.roleDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.roles') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={16} />}
                                onClick={() => router.visit(urls.create)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : undefined
                    }
                />

                <CategoryStatsGrid
                    locale={locale}
                    totalCategories={totalRoles}
                    totalActive={activeRoles}
                    totalHidden={inactiveRoles}
                    totalDeleted={systemRoles}
                    labels={{
                        total: t('role.stats.total'),
                        active: t('role.stats.active'),
                        hidden: t('role.stats.inactive'),
                        deleted: t('role.stats.system'),
                    }}
                />

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <RoleTable
                            roles={roles}
                            filters={filters}
                            locale={locale}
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
                    </Suspense>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
