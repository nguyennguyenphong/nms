import { lazy } from 'react';

import { useDonationFund } from '@/features/admin/donation-fund/hooks';
import type {
    DonationFund,
    DonationFundFilters,
    DonationFundStats as DonationFundStatsData,
    DonationFundUrls,
    PaginatedData,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundIndexProps {
    funds: PaginatedData<DonationFund>;
    stats: DonationFundStatsData;
    filters: DonationFundFilters;
    urls: DonationFundUrls;
}

const DonationFundStats = lazy(
    () =>
        import(
            '@/features/admin/donation-fund/components/DonationFundStats'
        ),
);

const FundTable = lazy(
    () => import('@/features/admin/donation-fund/components/FundTable'),
);

export default function IndexPage({
    funds,
    stats,
    filters,
    urls,
}: DonationFundIndexProps) {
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
    } = useDonationFund({
        filters,
        indexUrl: urls.index,
        currentPage: funds.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.donationFundsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.donationFundTitle')}
                    description={t('pageHeader.donationFundDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donationFunds') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <DonationFundStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <FundTable
                            funds={funds}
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
