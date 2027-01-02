import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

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
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationIndexProps {
    donations: PaginatedData<Donation>;
    stats: DonationStatsData;
    filters: DonationFilters;
    urls: DonationUrls;
}

const DonationStats = lazy(
    () => import('@/features/admin/donation/components/DonationStats'),
);

const DonationTable = lazy(
    () => import('@/features/admin/donation/components/DonationTable'),
);

export default function IndexPage({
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
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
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
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <DonationStats stats={stats} locale={locale} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <DonationTable
                            donations={donations}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onPageChange={handlePageChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
