import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import BuddhistStats from '@/features/admin/buddhist/components/BuddhistStats';
import BuddhistTable from '@/features/admin/buddhist/components/BuddhistTable';
import { useBuddhist } from '@/features/admin/buddhist/hooks';
import type { BuddhistIndexPageProps } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function BuddhistIndex({
    buddhists,
    totalRecords,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: BuddhistIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchBuddhists,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useBuddhist({
        filters,
        indexUrl: urls.index,
        currentPage: buddhists.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.buddhists')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.buddhistTitle')}
                    description={t('pageHeader.buddhistDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.buddhists') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                onClick={() => router.visit(urls.create!)}
                                leftSection={<Icon name="plus" size={16} />}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
                />

                <BuddhistStats
                    locale={locale}
                    totalRecords={totalRecords}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeleted}
                />

                <SectionCard padding="md">
                    <BuddhistTable
                        buddhists={buddhists}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearchSubmit={searchBuddhists}
                        onResetFilters={resetFilters}
                        onSortChange={changeSort}
                        onRecordsPerPageChange={changeRecordsPerPage}
                        onPageChange={(nextPage) => visitIndex({ page: nextPage })}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
