import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { TempleHeroIndexProps } from '@/features/admin/temple-heroes/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleHeroStats = lazy(
    () => import('@/features/admin/temple-heroes/components/TempleHeroStats'),
);

const TempleHeroTable = lazy(
    () => import('@/features/admin/temple-heroes/components/TempleHeroTable'),
);

export default function TempleHeroIndex({
    items,
    filters,
    stats,
    urls,
}: TempleHeroIndexProps) {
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
    } = useResourceFilters({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title="Banner Hero">
            <Stack gap="md">
                <PageHeader
                    title="Banner Hero"
                    description="Quản lý các khối banner trang chủ và từng chuyên mục."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Banner Hero' },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create!)}
                            >
                                Thêm mới
                            </AppButton>
                        ) : null
                    }
                />

                <LazySection height={104}>
                    <TempleHeroStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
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
                    </Suspense>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
