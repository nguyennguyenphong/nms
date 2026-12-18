import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { CommentIndexProps } from '@/features/admin/comments/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const CommentStats = lazy(
    () => import('@/features/admin/comments/components/CommentStats'),
);

const CommentTable = lazy(
    () => import('@/features/admin/comments/components/CommentTable'),
);

export default function CommentIndex({
    items,
    filters,
    stats,
    urls,
}: CommentIndexProps) {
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
        <AdminLayout title="Quản lý bình luận">
            <Stack gap="md">
                <PageHeader
                    title="Quản lý bình luận"
                    description="Kiểm duyệt, ghim và lọc bình luận spam."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Quản lý bình luận' },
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
                    <CommentStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <CommentTable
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
