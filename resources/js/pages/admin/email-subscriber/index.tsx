import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
import { useEmailSubscriber } from '@/features/admin/email-subscriber/hooks';
import type { EmailSubscriberIndexPageProps } from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const EmailSubscriberStats = lazy(
    () => import('@/features/admin/email-subscriber/components/EmailSubscriberStats'),
);

const EmailSubscriberTable = lazy(
    () => import('@/features/admin/email-subscriber/components/EmailSubscriberTable'),
);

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
            <AppStack>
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
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
