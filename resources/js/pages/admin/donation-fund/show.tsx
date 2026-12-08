import { Stack } from '@mantine/core';

import FundForm from '@/features/admin/donation-fund/components/FundForm/FundForm';
import type {
    DonationFund,
    DonationFundUrls,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundShowProps {
    item: DonationFund;
    urls: DonationFundUrls & { update: string; deleteConfirmation: string };
}

export default function DonationFundShow({ item, urls }: DonationFundShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.showDonationFundTitle', { name: item.fund_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationFundTitle', { name: item.fund_name })}
                    description={t('pageHeader.donationFundDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donationFunds'), href: urls.index },
                        { label: item.fund_name },
                    ]}
                />

                <FundForm
                    item={item}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
