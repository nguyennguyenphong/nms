import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import TempleMenuStats from '@/features/admin/temple-menus/components/TempleMenuStats';
import type { TempleMenuIndexProps } from '@/features/admin/temple-menus/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleMenuTable = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuTable'),
);

export default function TempleMenuIndex({
    items,
    filters,
    stats,
    urls,
}: TempleMenuIndexProps) {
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
        <AdminLayout title="Menu hệ thống">
            <Stack gap="md">
                <PageHeader
                    title="Menu hệ thống"
                    description="Quản lý cấu trúc menu quản trị và menu website."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Menu hệ thống' },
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

                <TempleMenuStats stats={stats} />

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
