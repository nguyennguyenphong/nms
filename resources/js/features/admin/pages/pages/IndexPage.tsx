import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { usePages } from '@/features/admin/pages/hooks';
import type { PageIndexPageProps } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PagesStats = lazy(
    () => import('@/features/admin/pages/components/PagesStats'),
);

const PagesTable = lazy(
    () => import('@/features/admin/pages/components/PagesTable'),
);

export default function IndexPage({
    pages,
    totalPages,
    activePages,
    systemPages,
    customPages,
    filters,
    urls,
}: PageIndexPageProps) {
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
    } = usePages({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.pagesTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.pagesTitle')}
                    description={t('pageHeader.pagesDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.pages') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <PagesStats
                        totalPages={totalPages}
                        activePages={activePages}
                        systemPages={systemPages}
                        customPages={customPages}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <PagesTable
                            pages={pages}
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
            </Stack>
        </AdminLayout>
    );
}
