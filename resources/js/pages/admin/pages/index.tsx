import { router, usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import PagesStats from '@/features/admin/pages/components/PagesStats';
import { usePages } from '@/features/admin/pages/hooks';
import type { PageIndexPageProps } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const PagesTable = lazy(
    () => import('@/features/admin/pages/components/PagesTable'),
);

export default function PagesIndex({
    pages,
    totalPages,
    activePages,
    systemPages,
    customPages,
    filters,
    urls,
}: PageIndexPageProps) {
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
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : undefined
                    }
                />

                <PagesStats
                    totalPages={totalPages}
                    activePages={activePages}
                    systemPages={systemPages}
                    customPages={customPages}
                />

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <PagesTable
                            pages={pages}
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
