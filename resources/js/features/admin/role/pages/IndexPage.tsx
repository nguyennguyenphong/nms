import { usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { useRole } from '@/features/admin/role/hooks';
import type { RoleIndexPageProps } from '@/features/admin/role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleStats = lazy(
    () => import('@/features/admin/role/components/RoleStats'),
);

const RoleTable = lazy(
    () => import('@/features/admin/role/components/RoleTable'),
);

export default function IndexPage({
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
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <RoleStats
                        locale={locale}
                        totalRoles={totalRoles}
                        activeRoles={activeRoles}
                        inactiveRoles={inactiveRoles}
                        systemRoles={systemRoles}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <RoleTable
                            roles={roles}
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
            </Stack>
        </AdminLayout>
    );
}
