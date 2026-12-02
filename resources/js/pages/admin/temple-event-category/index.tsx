import { Link, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { IconPlus } from '@tabler/icons-react';

import EventCategoryTable from '@/features/admin/temple-event-category/components/EventCategoryTable';
import TempleEventCategoryStats from '@/features/admin/temple-event-category/components/TempleEventCategoryStats';
import useEventCategoryIndex from '@/features/admin/temple-event-category/hooks/useEventCategoryIndex';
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

interface EventCategoryIndexProps {
    categories: PaginatedData<EventCategory>;
    totalCategories: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: EventCategoryFilters;
    urls: EventCategoryUrls & { create: string };
    labels: EventCategoryLabels;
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
    const index = useEventCategoryIndex({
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
                        <Link
                            href={urls.create}
                            className="inline-flex h-9 items-center gap-2 rounded-md bg-blue-600 px-4 text-sm font-medium text-white transition hover:bg-blue-700"
                        >
                            <IconPlus size={17} />
                            {labels.create}
                        </Link>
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
