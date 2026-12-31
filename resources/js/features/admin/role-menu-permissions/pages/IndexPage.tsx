import { lazy } from 'react';

import { useRoleMenuPermission } from '@/features/admin/role-menu-permissions/hooks';
import type { RoleMenuPermissionIndexProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader, SectionCard } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';

const RoleMenuPermissionStats = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionStats'
        ),
);
const RoleMenuPermissionTable = lazy(
    () =>
        import(
            '@/features/admin/role-menu-permissions/components/RoleMenuPermissionTable'
        ),
);

export default function IndexPage({
    items,
    filters,
    stats,
    urls,
}: RoleMenuPermissionIndexProps) {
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
    } = useRoleMenuPermission({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.roleMenuPermissionsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.roleMenuPermissionsTitle')}
                    description={t('pageHeader.roleMenuPermissionsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.roleMenuPermissions',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <RoleMenuPermissionStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <RoleMenuPermissionTable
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
