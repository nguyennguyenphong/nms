import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { usePermissionRole } from '@/features/admin/permission-role/hooks';
import type { PermissionRoleIndexPageProps } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionRoleStats = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleStats'
        ),
);

const PermissionRoleTable = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleTable'
        ),
);

export default function IndexPage({
    permissionRoles,
    filters,
    totalAssignments,
    activeAssignments,
    inactiveAssignments,
    urls,
}: PermissionRoleIndexPageProps) {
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
    } = usePermissionRole({
        indexUrl: urls.list,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.permissionRoleTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.permissionRoleTitle')}
                    description={t('pageHeader.permissionRoleDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.permissionRoles') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <PermissionRoleStats
                        totalAssignments={totalAssignments}
                        activeAssignments={activeAssignments}
                        inactiveAssignments={inactiveAssignments}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <PermissionRoleTable
                            permissionRoles={permissionRoles}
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
