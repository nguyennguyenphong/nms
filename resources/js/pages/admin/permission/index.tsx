import { router, usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import { usePermission } from '@/features/admin/permission/hooks';
import type { PermissionIndexPageProps } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionStats = lazy(
    () => import('@/features/admin/permission/components/PermissionStats'),
);

const PermissionTable = lazy(
    () => import('@/features/admin/permission/components/PermissionTable'),
);

export default function PermissionIndex({
    permissions,
    filters,
    totalPermissions,
    activePermissions,
    inactivePermissions,
    urls,
}: PermissionIndexPageProps) {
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

                <LazySection height={104}>
                    <PermissionStats
                    locale={locale}
                    totalPermissions={totalPermissions}
                    activePermissions={activePermissions}
                    inactivePermissions={inactivePermissions}
                />
                </LazySection>

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <PermissionTable
                            permissions={permissions}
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
