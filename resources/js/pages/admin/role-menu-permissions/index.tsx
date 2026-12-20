import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useRoleMenuPermission } from '@/features/admin/role-menu-permissions/hooks';
import type { RoleMenuPermissionIndexProps } from '@/features/admin/role-menu-permissions/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AppButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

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

export default function RoleMenuPermissionIndex({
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
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create!)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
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
