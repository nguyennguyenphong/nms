import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import AbbotStats from '@/features/admin/temple-abbot/components/AbbotStats';
import AbbotTable from '@/features/admin/temple-abbot/components/AbbotTable';
import { useTempleAbbot } from '@/features/admin/temple-abbot/hooks';
import type { TempleAbbotIndexPageProps } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function TempleAbbotIndex({
    abbots,
    totalRecords,
    totalCurrent,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: TempleAbbotIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchAbbots,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useTempleAbbot({
        filters,
        indexUrl: urls.index,
        currentPage: abbots.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.abbotsList')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeAbbotTitle')}
                    description={t('pageHeader.templeAbbotDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAbbots') },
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

                <AbbotStats
                    locale={locale}
                    totalRecords={totalRecords}
                    totalCurrent={totalCurrent}
                    totalHidden={totalHidden}
                    totalDeletedData={totalDeletedData}
                />

                <SectionCard padding="md">
                    <AbbotTable
                        abbots={abbots}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearchSubmit={searchAbbots}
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
