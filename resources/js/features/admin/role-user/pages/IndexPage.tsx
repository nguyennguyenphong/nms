import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { useRoleUser } from '@/features/admin/role-user/hooks';
import type { RoleUserIndexPageProps } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleUserStats = lazy(
    () => import('@/features/admin/role-user/components/RoleUserStats'),
);

const RoleUserTable = lazy(
    () => import('@/features/admin/role-user/components/RoleUserTable'),
);

export default function IndexPage({
    roleUsers,
    filters,
    totalAssignments,
    activeAssignments,
    revokedAssignments,
    urls,
}: RoleUserIndexPageProps) {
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
    } = useRoleUser({
        indexUrl: urls.list,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.roleUserTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.roleUserTitle')}
                    description={t('pageHeader.roleUserDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.roleUsers') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <RoleUserStats
                        totalAssignments={totalAssignments}
                        activeAssignments={activeAssignments}
                        revokedAssignments={revokedAssignments}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <RoleUserTable
                            roleUsers={roleUsers}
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
