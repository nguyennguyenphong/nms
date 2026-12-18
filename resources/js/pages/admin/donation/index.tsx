import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import { useDonation } from '@/features/admin/donation/hooks';
import type {
    Donation,
    DonationFilters,
    DonationStats as DonationStatsData,
    DonationUrls,
    PaginatedData,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationIndexProps {
    donations: PaginatedData<Donation>;
    stats: DonationStatsData;
    filters: DonationFilters;
    urls: DonationUrls & { create: string; editTemplate?: string };
}

const DonationStats = lazy(
    () => import('@/features/admin/donation/components/DonationStats'),
);

const DonationTable = lazy(
    () => import('@/features/admin/donation/components/DonationTable'),
);

export default function DonationIndex({
    donations,
    stats,
    filters,
    urls,
}: DonationIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchDonations,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useDonation({
        filters,
        indexUrl: urls.index,
        currentPage: donations.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.donationsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.donationTitle')}
                    description={t('pageHeader.donationDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donations') },
                    ]}
                    actions={
                        <AppGroup gap="xs">
                            <AppButton
                                onClick={() => router.visit(urls.create)}
                                leftSection={<Icon name="plus" size={17} />}
                            >
                                {t('actions.create')}
                            </AppButton>
                        </AppGroup>
                    }
                />

                <LazySection height={104}>
                    <DonationStats stats={stats} locale={locale} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <DonationTable
                        donations={donations}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchDonations}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
