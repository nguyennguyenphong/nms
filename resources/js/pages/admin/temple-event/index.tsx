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
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from '@/shared/i18n';

interface TempleEventIndexProps {
    events: PaginatedData<TempleEvent>;
    totalEvents: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: TempleEventFilters;
    urls: TempleEventUrls & { create: string };
}

export default function TempleEventIndex({
    events,
    totalEvents,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: TempleEventIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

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
        <AdminLayout title={t("layout.sidebar.eventsList")}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventTitle")}
                    description={t("pageHeader.templeEventDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.templeEvent") },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <TempleEventStats
                    totalEvents={totalEvents}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeleted}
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
