import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useEmailSubscriber } from '@/features/admin/email-subscriber/hooks';
import type { EmailSubscriberIndexPageProps } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const EmailSubscriberStats = lazy(
    () =>
        import(
            '@/features/admin/email-subscriber/components/EmailSubscriberStats'
        ),
);

const EmailSubscriberTable = lazy(
    () =>
        import(
            '@/features/admin/email-subscriber/components/EmailSubscriberTable'
        ),
);

export default function IndexPage({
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
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useEmailSubscriber({
        filters,
        indexUrl: urls.index,
        currentPage: subscribers.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.emailSubscribers')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.emailSubscriberTitle')}
                    description={t('pageHeader.emailSubscriberDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.emailSubscribers') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <EmailSubscriberStats
                        locale={locale}
                        totalRecords={totalRecords}
                        totalActive={totalActive}
                        totalPending={totalPending}
                        totalUnsubscribed={totalUnsubscribed}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <EmailSubscriberTable
                            subscribers={subscribers}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
