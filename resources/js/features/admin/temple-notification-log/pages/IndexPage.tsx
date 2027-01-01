import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleNotificationLog } from '@/features/admin/temple-notification-log/hooks';
import type {
    LogFilters,
    LogUrls,
    PaginatedData,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader, SectionCard } from '@/shared/ui';

export interface TempleNotificationLogIndexProps {
    logs: PaginatedData<TempleNotificationLog>;
    totalLogs: number;
    totalSent: number;
    totalDelivered: number;
    totalFailed: number;
    filters: LogFilters;
    urls: LogUrls;
}

const TempleNotificationLogStats = lazy(
    () =>
        import(
            '@/features/admin/temple-notification-log/components/TempleNotificationLogStats'
        ),
);

const LogTable = lazy(
    () =>
        import('@/features/admin/temple-notification-log/components/LogTable'),
);

export default function TempleNotificationLogIndexPage({
    logs,
    totalLogs,
    totalSent,
    totalDelivered,
    totalFailed,
    filters,
    urls,
}: TempleNotificationLogIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchLogs,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        changePage,
        navigateToDetail,
        navigateToDelete,
    } = useTempleNotificationLog({
        filters,
        indexUrl: urls.index,
        currentPage: logs.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.notificationsLogs')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNotificationLogTitle')}
                    description={t(
                        'pageHeader.templeNotificationLogDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeNotificationLog',
                            ),
                        },
                    ]}
                />

                <LazySection height={104}>
                    <TempleNotificationLogStats
                        totalLogs={totalLogs}
                        totalSent={totalSent}
                        totalDelivered={totalDelivered}
                        totalFailed={totalFailed}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <LogTable
                            logs={logs}
                            filters={filters}
                            locale={locale}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearch={searchLogs}
                            onClearFilters={resetFilters}
                            onSortChange={changeSort}
                            onPageChange={changePage}
                            onRecordsPerPageChange={changeRecordsPerPage}
                            onView={navigateToDetail}
                            onDelete={navigateToDelete}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
