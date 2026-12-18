import { router } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import type { TempleRefugeRegistrationIndexProps } from '@/features/admin/temple-refuge-registrations/types';
import { useResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleRefugeRegistrationStats = lazy(
    () => import('@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationStats'),
);

const TempleRefugeRegistrationTable = lazy(
    () => import('@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationTable'),
);

export default function TempleRefugeRegistrationIndex({
    items,
    filters,
    stats,
    urls,
}: TempleRefugeRegistrationIndexProps) {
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
        <AdminLayout title="Đăng ký Quy Y Tam Bảo">
            <Stack gap="md">
                <PageHeader
                    title="Đăng ký Quy Y Tam Bảo"
                    description="Quản lý hồ sơ đăng ký quy y và cấp pháp danh."
                    breadcrumbs={[
                        { label: 'Bảng điều khiển' },
                        { label: 'Đăng ký Quy Y Tam Bảo' },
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
                    <TempleRefugeRegistrationStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <Suspense fallback={<Skeleton height={320} radius="md" />}>
                        <TempleRefugeRegistrationTable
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
