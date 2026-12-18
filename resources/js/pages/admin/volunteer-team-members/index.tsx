import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import VolunteerTeamMemberStats from '@/features/admin/volunteer-team-members/components/VolunteerTeamMemberStats';
import type { VolunteerTeamMemberIndexProps } from '@/features/admin/volunteer-team-members/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const VolunteerTeamMemberTable = lazy(
    () => import('@/features/admin/volunteer-team-members/components/VolunteerTeamMemberTable'),
);

export default function VolunteerTeamMemberIndex({
    items,
    filters,
    stats,
    urls,
}: VolunteerTeamMemberIndexProps) {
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
        <AdminLayout title="Thành viên đội tình nguyện">
            <Stack gap="md">
                <PageHeader
                    title="Thành viên đội tình nguyện"
                    description="Quản lý danh sách thành viên thuộc các đội tình nguyện."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Thành viên đội tình nguyện' },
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

                <VolunteerTeamMemberStats stats={stats} />

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <VolunteerTeamMemberTable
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
