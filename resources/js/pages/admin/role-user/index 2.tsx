import { router, usePage } from '@inertiajs/react';
import { SimpleGrid, Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense, useMemo } from 'react';

import { useRoleUser } from '@/features/admin/role-user/hooks/useRoleUser';
import type { RoleUserIndexPageProps } from '@/features/admin/role-user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import StatCard from '@/shared/ui/data-display/StatCard';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleUserTable = lazy(
    () => import('@/features/admin/role-user/components/RoleUserTable'),
);

export default function RoleUserIndex({
    roleUsers,
    filters,
    totalAssignments,
    activeAssignments,
    revokedAssignments,
    urls,
}: RoleUserIndexPageProps) {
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
                        label={t('roleUser.stats.total')}
                        value={numberFormat.format(totalAssignments)}
                    />
                    <StatCard
                        label={t('roleUser.stats.active')}
                        value={numberFormat.format(activeAssignments)}
                        color="green"
                    />
                    <StatCard
                        label={t('roleUser.stats.revoked')}
                        value={numberFormat.format(revokedAssignments)}
                        color="orange"
                    />
                </SimpleGrid>

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <RoleUserTable
                            roleUsers={roleUsers}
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
