import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import EventCategoryTable from '@/features/admin/temple-event-category/components/EventCategoryTable';
import TempleEventCategoryStats from '@/features/admin/temple-event-category/components/TempleEventCategoryStats';
import useTempleEventCategory from '@/features/admin/temple-event-category/hooks/useTempleEventCategory';
import type {
    EventCategory,
    EventCategoryFilters,
    EventCategoryLabels,
    EventCategoryUrls,
    PaginatedData,
} from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import SectionCard from '@/shared/ui/layout/SectionCard';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface EventCategoryIndexProps {
    categories: PaginatedData<EventCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: EventCategoryFilters;
    urls: EventCategoryUrls & { create: string };
    labels: EventCategoryLabels;
    back_to_list: EventCategoryLabels;
}

export default function EventCategoryIndex({
    categories,
    totalCategories,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
    labels,
}: EventCategoryIndexProps) {
    const { locale } = usePage<AdminSharedProps>().props;
    const index = useTempleEventCategory({
        filters,
        indexUrl: urls.index,
        currentPage: categories.current_page,
    });

    return (
        <AdminLayout title={labels.title}>
            <Stack gap="md">
                <PageHeader
                    title={labels.title}
                    description={labels.description}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            aria-label={labels.create}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {labels.create}
                        </AppButton>
                    }
                />

                <TempleEventCategoryStats
                    labels={labels}
                    locale={locale}
                    totalCategories={totalCategories}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <EventCategoryTable
                        categories={categories}
                        filters={filters}
                        labels={labels}
                        locale={locale}
                        search={index.search}
                        fetching={index.fetching}
                        hasActiveFilters={index.hasActiveFilters}
                        onSearchChange={index.setSearch}
                        onSearch={index.searchCategories}
                        onClearFilters={index.resetFilters}
                        onSortChange={index.changeSort}
                        onPageChange={index.changePage}
                        onRecordsPerPageChange={index.changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
