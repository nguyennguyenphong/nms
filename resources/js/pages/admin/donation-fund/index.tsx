import { lazy } from 'react';
import { router, usePage } from '@inertiajs/react';
import { AppStack } from '@/shared/ui';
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
import LazySection from '@/shared/ui/feedback/LazySection';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundIndexProps {
    funds: PaginatedData<DonationFund>;
    stats: DonationFundStatsData;
    filters: DonationFundFilters;
    urls: DonationFundUrls & { create: string };
}

const DonationFundStats = lazy(
    () => import('@/features/admin/donation-fund/components/DonationFundStats'),
);

const FundTable = lazy(
    () => import('@/features/admin/donation-fund/components/FundTable'),
);

export default function DonationFundIndex({
    funds,
    stats,
    filters,
    urls,
}: DonationFundIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchFunds,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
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
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <LazySection height={104}>
                    <DonationFundStats stats={stats} />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                    <FundTable
                        funds={funds}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchFunds}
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
