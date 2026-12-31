import { Stack } from '@mantine/core';
import { lazy } from 'react';

import { useSecurityLog } from '@/features/admin/security-log/hooks';
import type { SecurityLogIndexPageProps } from '@/features/admin/security-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import LazySection from '@/shared/ui/feedback/LazySection';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const SecurityLogStats = lazy(
    () => import('@/features/admin/security-log/components/SecurityLogStats'),
);

const SecurityLogTable = lazy(
    () => import('@/features/admin/security-log/components/SecurityLogTable'),
);

export default function IndexPage({
    logs,
    filters,
    totalLogs,
    successLogs,
    failedLogs,
    suspiciousLogs,
    eventTypeOptions,
    severityOptions,
    statusOptions,
    urls,
}: SecurityLogIndexPageProps) {
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleEventTypeFilterChange,
        handleSeverityFilterChange,
        handleStatusFilterChange,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useSecurityLog({
        indexUrl: urls.list,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.securityLogTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.securityLogTitle')}
                    description={t('pageHeader.securityLogDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.securityLogs') },
                    ]}
                />

                <FeedbackAlert
                    color="blue"
                    icon={<Icon name="infoCircle" size={18} />}
                    title={t('securityLog.readOnlyNoticeTitle')}
                >
                    {t('securityLog.readOnlyNotice')}
                </FeedbackAlert>

                <LazySection height={104}>
                    <SecurityLogStats
                        totalLogs={totalLogs}
                        successLogs={successLogs}
                        failedLogs={failedLogs}
                        suspiciousLogs={suspiciousLogs}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={320}>
                        <SecurityLogTable
                            logs={logs}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            eventTypeOptions={eventTypeOptions}
                            severityOptions={severityOptions}
                            statusOptions={statusOptions}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onEventTypeFilterChange={
                                handleEventTypeFilterChange
                            }
                            onSeverityFilterChange={handleSeverityFilterChange}
                            onStatusFilterChange={handleStatusFilterChange}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
