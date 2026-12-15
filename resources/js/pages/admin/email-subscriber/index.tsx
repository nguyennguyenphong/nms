import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import EmailSubscriberStats from '@/features/admin/email-subscriber/components/EmailSubscriberStats';
import EmailSubscriberTable from '@/features/admin/email-subscriber/components/EmailSubscriberTable';
import { useEmailSubscriber } from '@/features/admin/email-subscriber/hooks';
import type { EmailSubscriberIndexPageProps } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export default function EmailSubscriberIndex({
    subscribers,
    totalRecords,
    totalActive,
    totalPending,
    totalUnsubscribed,
    filters,
    urls,
}: EmailSubscriberIndexPageProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchSubscribers,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useEmailSubscriber({
        filters,
        indexUrl: urls.index,
        currentPage: subscribers.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.emailSubscribers')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.emailSubscriberTitle')}
                    description={t('pageHeader.emailSubscriberDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.emailSubscribers') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                onClick={() => router.visit(urls.create!)}
                                leftSection={<Icon name="plus" size={16} />}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
                />

                <EmailSubscriberStats
                    locale={locale}
                    totalRecords={totalRecords}
                    totalActive={totalActive}
                    totalPending={totalPending}
                    totalUnsubscribed={totalUnsubscribed}
                />

                <SectionCard padding="md">
                    <EmailSubscriberTable
                        subscribers={subscribers}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearchSubmit={searchSubscribers}
                        onResetFilters={resetFilters}
                        onSortChange={changeSort}
                        onRecordsPerPageChange={changeRecordsPerPage}
                        onPageChange={(nextPage) => visitIndex({ page: nextPage })}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
