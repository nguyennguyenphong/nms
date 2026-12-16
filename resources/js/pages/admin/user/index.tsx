import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import UserStats from '@/features/admin/user/components/UserStats';
import UserTable from '@/features/admin/user/components/UserTable';
import { useUser } from '@/features/admin/user/hooks';
import type { UserIndexPageProps } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function UserIndex({
    users,
    totalUsers,
    totalActive,
    totalInactive,
    totalLocked,
    filters,
    urls,
}: UserIndexPageProps) {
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
    } = useUser({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.userTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.userTitle')}
                    description={t('pageHeader.userDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.users') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={16} />}
                                onClick={() => router.visit(urls.create!)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : undefined
                    }
                />

                <UserStats
                    locale={locale}
                    totalUsers={totalUsers}
                    totalActive={totalActive}
                    totalInactive={totalInactive}
                    totalLocked={totalLocked}
                />

                <SectionCard padding="md">
                    <UserTable
                        users={users}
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
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
