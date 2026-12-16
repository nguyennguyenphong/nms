import { router, usePage } from '@inertiajs/react';
import { SimpleGrid, Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense, useMemo } from 'react';

import { usePermission } from '@/features/admin/permission/hooks/usePermission';
import type { PermissionIndexPageProps } from '@/features/admin/permission/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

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
    const numberFormat = useMemo(() => new Intl.NumberFormat(locale), [locale]);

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

                <SimpleGrid cols={{ base: 1, sm: 3 }}>
                    <StatCard
                        label={t('permission.stats.total')}
                        value={numberFormat.format(totalPermissions)}
                    />
                    <StatCard
                        label={t('permission.stats.active')}
                        value={numberFormat.format(activePermissions)}
                        color="green"
                    />
                    <StatCard
                        label={t('permission.stats.inactive')}
                        value={numberFormat.format(inactivePermissions)}
                        color="gray"
                    />
                </SimpleGrid>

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
