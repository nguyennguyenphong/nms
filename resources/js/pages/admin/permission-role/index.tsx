import { router, usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import { usePermissionRole } from '@/features/admin/permission-role/hooks';
import type { PermissionRoleIndexPageProps } from '@/features/admin/permission-role/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PermissionRoleStats = lazy(
    () => import('@/features/admin/permission-role/components/PermissionRoleStats'),
);

const PermissionRoleTable = lazy(
    () =>
        import(
            '@/features/admin/permission-role/components/PermissionRoleTable'
        ),
);

export default function PermissionRoleIndex({
    permissionRoles,
    filters,
    totalAssignments,
    activeAssignments,
    inactiveAssignments,
    urls,
}: PermissionRoleIndexPageProps) {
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
                    <PermissionRoleStats
                    locale={locale}
                    totalAssignments={totalAssignments}
                    activeAssignments={activeAssignments}
                    inactiveAssignments={inactiveAssignments}
                />
                </LazySection>

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <PermissionRoleTable
                            permissionRoles={permissionRoles}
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
