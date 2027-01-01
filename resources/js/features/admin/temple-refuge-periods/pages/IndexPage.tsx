import { lazy } from 'react';

import { useTempleRefugePeriod } from '@/features/admin/temple-refuge-periods/hooks';
import type { TempleRefugePeriodIndexProps } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

const TempleRefugePeriodStats = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodStats'
        ),
);

const TempleRefugePeriodTable = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodTable'
        ),
);

export default function TempleRefugePeriodIndexPage({
    items,
    filters,
    stats,
    urls,
}: TempleRefugePeriodIndexProps) {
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
    } = useTempleRefugePeriod({
        indexUrl: urls.index,
        createUrl: urls.create,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeRefugePeriodsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeRefugePeriodsTitle')}
                    description={t('pageHeader.templeRefugePeriodsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugePeriods',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleRefugePeriodStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <TempleRefugePeriodTable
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
