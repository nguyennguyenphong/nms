import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { usePermission } from '@/features/admin/permission/hooks';
import type { PermissionIndexPageProps } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionStats = lazy(
    () => import('@/features/admin/permission/components/PermissionStats'),
);

const PermissionTable = lazy(
    () => import('@/features/admin/permission/components/PermissionTable'),
);

export default function IndexPage({
    permissions,
    filters,
    totalPermissions,
    activePermissions,
    inactivePermissions,
    urls,
}: PermissionIndexPageProps) {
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
    } = usePermission({
        indexUrl: urls.list,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.permissionTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionTitle')}
                    description={t('pageHeader.permissionDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.permissions') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <PermissionStats
                        totalPermissions={totalPermissions}
                        activePermissions={activePermissions}
                        inactivePermissions={inactivePermissions}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <PermissionTable
                            permissions={permissions}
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
