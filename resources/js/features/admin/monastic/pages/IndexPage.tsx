import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useMonastic } from '@/features/admin/monastic/hooks';
import type { MonasticIndexPageProps } from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const MonasticStats = lazy(
    () => import('@/features/admin/monastic/components/MonasticStats'),
);

const MonasticTable = lazy(
    () => import('@/features/admin/monastic/components/MonasticTable'),
);

export default function IndexPage({
    monastics,
    totalRecords,
    totalCurrent,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: MonasticIndexPageProps) {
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
    } = useMonastic({
        filters,
        indexUrl: urls.index,
        currentPage: monastics.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.monastics')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.monasticTitle')}
                    description={t('pageHeader.monasticDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.monastics') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <MonasticStats
                        locale={locale}
                        totalRecords={totalRecords}
                        totalCurrent={totalCurrent}
                        totalHidden={totalHidden}
                        totalDeletedData={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <MonasticTable
                            monastics={monastics}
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
