import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { RoleMenuPermissionIndexProps } from '@/features/admin/role-menu-permissions/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const RoleMenuPermissionStats = lazy(
    () => import('@/features/admin/role-menu-permissions/components/RoleMenuPermissionStats'),
);

const RoleMenuPermissionTable = lazy(
    () => import('@/features/admin/role-menu-permissions/components/RoleMenuPermissionTable'),
);

export default function RoleMenuPermissionIndex({
    items,
    filters,
    stats,
    urls,
}: RoleMenuPermissionIndexProps) {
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
        <AdminLayout title="Phân quyền Menu theo Vai trò">
            <Stack gap="md">
                <PageHeader
                    title="Phân quyền Menu theo Vai trò"
                    description="Cấu hình hiển thị từng mục menu theo vai trò người dùng."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Phân quyền Menu theo Vai trò' },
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
                    <RoleMenuPermissionStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <RoleMenuPermissionTable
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
