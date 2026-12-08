import { Stack } from '@mantine/core';

import DonationForm from '@/features/admin/donation/components/DonationForm/DonationForm';
import type {
    BuddhistSelectOption,
    DonationFundOption,
    DonationUrls,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationCreateProps {
    funds: DonationFundOption[];
    buddhists: BuddhistSelectOption[];
    events: SelectOption[];
    charityActivities: SelectOption[];
    statuses: SelectOption[];
    paymentMethods: SelectOption[];
    urls: DonationUrls & { store: string };
}

export default function DonationCreate({
    funds,
    buddhists,
    events,
    charityActivities,
    statuses,
    paymentMethods,
    urls,
}: DonationCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.donationsCreate')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationCreateTitle')}
                    description={t('pageHeader.donationCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donations'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createDonation') },
                    ]}
                />

                <DonationForm
                    funds={funds}
                    buddhists={buddhists}
                    events={events}
                    charityActivities={charityActivities}
                    statuses={statuses}
                    paymentMethods={paymentMethods}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
