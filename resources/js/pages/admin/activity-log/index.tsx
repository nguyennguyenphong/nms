import { usePage } from '@inertiajs/react';
import { Skeleton, Stack } from '@mantine/core';
import { lazy, Suspense } from 'react';

import ActivityLogStats from '@/features/admin/activity-log/components/ActivityLogStats';
import { useActivityLog } from '@/features/admin/activity-log/hooks';
import type { ActivityLogIndexPageProps } from '@/features/admin/activity-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const ActivityLogTable = lazy(
    () => import('@/features/admin/activity-log/components/ActivityLogTable'),
);

export default function ActivityLogIndex({
    logs,
    filters,
    totalLogs,
    successLogs,
    failedLogs,
    securityLogs,
    actionOptions,
    severityOptions,
    statusOptions,
    urls,
}: ActivityLogIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleActionFilterChange,
        handleSeverityFilterChange,
        handleStatusFilterChange,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useActivityLog({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.activityLogTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.activityLogTitle')}
                    description={t('pageHeader.activityLogDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.activityLogs') },
                    ]}
                />

                <FeedbackAlert
                    color="blue"
                    icon={<Icon name="infoCircle" size={18} />}
                    title={t('activityLog.readOnlyNoticeTitle')}
                >
                    {t('activityLog.readOnlyNotice')}
                </FeedbackAlert>

                <ActivityLogStats
                    locale={locale}
                    totalLogs={totalLogs}
                    successLogs={successLogs}
                    failedLogs={failedLogs}
                    securityLogs={securityLogs}
                />

                <SectionCard padding="md">
                    <Suspense fallback={<Skeleton height={320} animate />}>
                        <ActivityLogTable
                            logs={logs}
                            filters={filters}
                            locale={locale}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            actionOptions={actionOptions}
                            severityOptions={severityOptions}
                            statusOptions={statusOptions}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onActionFilterChange={handleActionFilterChange}
                            onSeverityFilterChange={handleSeverityFilterChange}
                            onStatusFilterChange={handleStatusFilterChange}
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
