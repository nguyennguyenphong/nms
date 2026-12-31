import { lazy } from 'react';

import { useTempleMenu } from '@/features/admin/temple-menus/hooks';
import type { TempleMenuIndexProps } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

const TempleMenuStats = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuStats'),
);

const TempleMenuTable = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuTable'),
);

export default function TempleMenuIndexPage({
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeMenusTitle')}
                    description={t('pageHeader.templeMenusDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeMenus') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleMenuStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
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
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
