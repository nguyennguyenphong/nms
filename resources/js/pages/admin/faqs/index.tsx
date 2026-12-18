import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { FaqIndexProps } from '@/features/admin/faqs/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqStats = lazy(
    () => import('@/features/admin/faqs/components/FaqStats'),
);

const FaqTable = lazy(
    () => import('@/features/admin/faqs/components/FaqTable'),
);

export default function FaqIndex({
    items,
    filters,
    stats,
    urls,
}: FaqIndexProps) {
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
        <AdminLayout title="Câu hỏi thường gặp (FAQ)">
            <Stack gap="md">
                <PageHeader
                    title="Câu hỏi thường gặp (FAQ)"
                    description="Quản lý các câu hỏi và giải đáp thắc mắc."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Câu hỏi thường gặp (FAQ)' },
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
                    <FaqStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <FaqTable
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
