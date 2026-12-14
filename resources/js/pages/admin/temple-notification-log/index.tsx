import { usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import LogTable from '@/features/admin/temple-notification-log/components/LogTable';
import TempleNotificationLogStats from '@/features/admin/temple-notification-log/components/TempleNotificationLogStats';
import { useTempleNotificationLog } from '@/features/admin/temple-notification-log/hooks';
import type {
    LogFilters,
    LogUrls,
    PaginatedData,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNotificationLogIndexProps {
    logs: PaginatedData<TempleNotificationLog>;
    totalLogs: number;
    totalSent: number;
    totalDelivered: number;
    totalFailed: number;
    filters: LogFilters;
    urls: LogUrls;
}

export default function TempleNotificationLogIndex({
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
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNotificationLogTitle')}
                    description={t('pageHeader.templeNotificationLogDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNotificationLog') },
                    ]}
                />

                <TempleNotificationLogStats
                    totalLogs={totalLogs}
                    totalSent={totalSent}
                    totalDelivered={totalDelivered}
                    totalFailed={totalFailed}
                />

                <SectionCard padding="md">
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
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
