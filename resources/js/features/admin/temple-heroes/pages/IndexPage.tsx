import { Deferred } from '@inertiajs/react';
import { Skeleton } from '@mantine/core';
import { lazy } from 'react';

import { useTempleHero } from '@/features/admin/temple-heroes/hooks';
import type { TempleHeroIndexProps } from '@/features/admin/temple-heroes/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

const TempleHeroStats = lazy(
    () => import('@/features/admin/temple-heroes/components/TempleHeroStats'),
);

const TempleHeroTable = lazy(
    () => import('@/features/admin/temple-heroes/components/TempleHeroTable'),
);

export default function TempleHeroIndexPage({
    items,
    filters,
    stats,
    urls,
}: TempleHeroIndexProps) {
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
    } = useTempleHero({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeHeroesTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeHeroesTitle')}
                    description={t('pageHeader.templeHeroesDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeHeroes') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <Deferred
                        data="stats"
                        fallback={<Skeleton height={104} radius="md" animate />}
                    >
                        <TempleHeroStats
                            stats={
                                stats ?? {
                                    total: 0,
                                    active: 0,
                                    inactive: 0,
                                    deleted: 0,
                                }
                            }
                        />
                    </Deferred>
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <TempleHeroTable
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
