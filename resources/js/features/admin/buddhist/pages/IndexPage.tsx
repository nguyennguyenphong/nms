import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useBuddhist } from '@/features/admin/buddhist/hooks';
import type { BuddhistIndexPageProps } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const BuddhistStats = lazy(
    () => import('@/features/admin/buddhist/components/BuddhistStats'),
);

const BuddhistTable = lazy(
    () => import('@/features/admin/buddhist/components/BuddhistTable'),
);

export default function IndexPage({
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
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useBuddhist({
        filters,
        indexUrl: urls.index,
        currentPage: buddhists.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.buddhists')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.buddhistTitle')}
                    description={t('pageHeader.buddhistDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.buddhists') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <BuddhistStats
                        locale={locale}
                        totalRecords={totalRecords}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeleted}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <BuddhistTable
                            buddhists={buddhists}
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
