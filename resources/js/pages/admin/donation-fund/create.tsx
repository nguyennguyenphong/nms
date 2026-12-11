import { Stack } from '@mantine/core';

import FundForm from '@/features/admin/donation-fund/components/FundForm/FundForm';
import type { DonationFundUrls } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundCreateProps {
    urls: DonationFundUrls & { store: string };
}

export default function DonationFundCreate({ urls }: DonationFundCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.donationFundsCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationFundCreateTitle')}
                    description={t('pageHeader.donationFundCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donationFunds'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createDonationFund') },
                    ]}
                />

                <FundForm indexUrl={urls.index} actionUrl={urls.store} />
            </Stack>
        </AdminLayout>
    );
}
