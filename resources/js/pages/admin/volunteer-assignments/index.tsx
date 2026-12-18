import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { VolunteerAssignmentIndexProps } from '@/features/admin/volunteer-assignments/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerAssignmentStats = lazy(
    () => import('@/features/admin/volunteer-assignments/components/VolunteerAssignmentStats'),
);

const VolunteerAssignmentTable = lazy(
    () => import('@/features/admin/volunteer-assignments/components/VolunteerAssignmentTable'),
);

export default function VolunteerAssignmentIndex({
    items,
    filters,
    stats,
    urls,
}: VolunteerAssignmentIndexProps) {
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
        <AdminLayout title="Phân công tình nguyện">
            <Stack gap="md">
                <PageHeader
                    title="Phân công tình nguyện"
                    description="Phân công lịch trực và nhiệm vụ cho tình nguyện viên."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân công tình nguyện' },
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
                    <VolunteerAssignmentStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <VolunteerAssignmentTable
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
