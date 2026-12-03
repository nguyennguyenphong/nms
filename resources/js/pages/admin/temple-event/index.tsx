import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import EventTable from '@/features/admin/temple-event/components/EventTable';
import TempleEventStats from '@/features/admin/temple-event/components/TempleEventStats';
import useTempleEvent from '@/features/admin/temple-event/hooks/useTempleEvent';
import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleEventIndexProps {
    events: PaginatedData<TempleEvent>;
    totalEvents: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: TempleEventFilters;
    urls: TempleEventUrls & { create: string };
}

export default function TempleEventIndex({
    events,
    totalEvents,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: TempleEventIndexProps) {
    const { locale } = usePage<AdminSharedProps>().props;

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchEvents,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useTempleEvent({
        filters,
        indexUrl: urls.index,
        currentPage: events.current_page,
    });

    return (
        <AdminLayout title="Quản lý sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Quản lý sự kiện"
                    description="Danh sách các sự kiện chùa trên hệ thống."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Sự kiện' },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            Thêm sự kiện
                        </AppButton>
                    }
                />

                <TempleEventStats
                    totalEvents={totalEvents}
                    totalHidden={totalHidden}
                    totalDeletedData={totalDeletedData}
                />

                <SectionCard padding="md">
                    <EventTable
                        events={events}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchEvents}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
