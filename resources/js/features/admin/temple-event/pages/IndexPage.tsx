import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import useTempleEvent from '@/features/admin/temple-event/hooks/useTempleEvent';
import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

export interface TempleEventIndexProps {
    events: PaginatedData<TempleEvent>;
    totalEvents: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: TempleEventFilters;
    urls: TempleEventUrls & { create?: string };
}

const TempleEventStats = lazy(
    () => import('@/features/admin/temple-event/components/TempleEventStats'),
);

const EventTable = lazy(
    () => import('@/features/admin/temple-event/components/EventTable'),
);

export default function TempleEventIndexPage({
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
        handlePageChange,
    } = useTempleEvent({
        filters,
        indexUrl: urls.index,
        currentPage: events.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.eventsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventTitle')}
                    description={t('pageHeader.templeEventDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeEvent') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleEventStats
                        totalEvents={totalEvents}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeleted}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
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
                            onPageChange={handlePageChange}
                            onRecordsPerPageChange={changeRecordsPerPage}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
