import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import { useTempleMenu } from '@/features/admin/temple-menus/hooks';
import type { TempleMenuIndexProps } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleMenuStats = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuStats'),
);

const TempleMenuTable = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuTable'),
);

export default function TempleMenuIndex({
    items,
    filters,
    stats,
    urls,
}: TempleMenuIndexProps) {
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
    } = useTempleMenu({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeMenusTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeMenusTitle')}
                    description={t('pageHeader.templeMenusDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeMenus') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create!)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
                />

                <LazySection height={104}>
                    <TempleMenuStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <TempleMenuTable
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
                    </Suspense>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
