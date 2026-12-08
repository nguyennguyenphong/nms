import { router, usePage } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';

import DonationStats from '@/features/admin/donation/components/DonationStats';
import DonationTable from '@/features/admin/donation/components/DonationTable';
import { useDonation } from '@/features/admin/donation/hooks';
import type {
    Donation,
    DonationFilterOptions,
    DonationFilters,
    DonationStats as DonationStatsData,
    DonationUrls,
    PaginatedData,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationIndexProps {
    donations: PaginatedData<Donation>;
    stats: DonationStatsData;
    filters: DonationFilters;
    filterOptions: DonationFilterOptions;
    urls: DonationUrls & { create: string; editTemplate?: string };
}

export default function DonationIndex({
    donations,
    stats,
    filters,
    filterOptions,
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
        changeFundFilter,
        changeStatusFilter,
        changePaymentMethodFilter,
        visitIndex,
    } = useDonation({
        filters,
        indexUrl: urls.index,
        currentPage: donations.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.donationsList')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationTitle')}
                    description={t('pageHeader.donationDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donations') },
                    ]}
                    actions={
                        <Group gap="xs">
                            {urls.editTemplate && (
                                <AppButton
                                    variant="default"
                                    onClick={() => router.visit(urls.editTemplate!)}
                                    leftSection={<Icon name="fileText" size={17} />}
                                >
                                    {t('donation.editTemplate')}
                                </AppButton>
                            )}
                            <AppButton
                                onClick={() => router.visit(urls.create)}
                                leftSection={<Icon name="plus" size={17} />}
                            >
                                {t('actions.create')}
                            </AppButton>
                        </Group>
                    }
                />

                <DonationStats stats={stats} locale={locale} />

                <SectionCard padding="md">
                    <DonationTable
                        donations={donations}
                        filters={filters}
                        filterOptions={filterOptions}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchDonations}
                        onClearFilters={resetFilters}
                        onFundFilterChange={changeFundFilter}
                        onStatusFilterChange={changeStatusFilter}
                        onPaymentMethodFilterChange={changePaymentMethodFilter}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
