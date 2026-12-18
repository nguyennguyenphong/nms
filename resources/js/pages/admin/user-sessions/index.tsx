import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { UserSessionIndexProps } from '@/features/admin/user-sessions/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const UserSessionStats = lazy(
    () => import('@/features/admin/user-sessions/components/UserSessionStats'),
);

const UserSessionTable = lazy(
    () => import('@/features/admin/user-sessions/components/UserSessionTable'),
);

export default function UserSessionIndex({
    items,
    filters,
    stats,
    urls,
}: UserSessionIndexProps) {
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
        defaultSortBy: 'lastActivityAt',
    });

    return (
        <AdminLayout title="Quản lý phiên đăng nhập">
            <Stack gap="md">
                <PageHeader
                    title="Quản lý phiên đăng nhập"
                    description="Theo dõi phiên hoạt động, phát hiện bất thường và thu hồi phiên đáng ngờ ngay lập tức."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý phiên đăng nhập' },
                    ]}
                />

                <LazySection height={104}>
                    <UserSessionStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <UserSessionTable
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
