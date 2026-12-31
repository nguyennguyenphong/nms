import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleAbbot } from '@/features/admin/temple-abbot/hooks';
import type { TempleAbbotIndexPageProps } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

const AbbotStats = lazy(
    () => import('@/features/admin/temple-abbot/components/AbbotStats'),
);

const AbbotTable = lazy(
    () => import('@/features/admin/temple-abbot/components/AbbotTable'),
);

export default function TempleAbbotIndexPage({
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
        handlePageChange,
    } = useTempleAbbot({
        filters,
        indexUrl: urls.index,
        currentPage: abbots.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.abbotsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAbbotTitle')}
                    description={t('pageHeader.templeAbbotDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAbbots') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <AbbotStats
                        locale={locale}
                        totalRecords={totalRecords}
                        totalCurrent={totalCurrent}
                        totalHidden={totalHidden}
                        totalDeletedData={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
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
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
