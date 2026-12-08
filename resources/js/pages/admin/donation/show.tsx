import { Stack } from '@mantine/core';

import DonationForm from '@/features/admin/donation/components/DonationForm/DonationForm';
import type {
    BuddhistSelectOption,
    Donation,
    DonationUrls,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationShowProps {
    item: Donation;
    funds: SelectOption[];
    buddhists: BuddhistSelectOption[];
    events: SelectOption[];
    charityActivities: SelectOption[];
    statuses: SelectOption[];
    paymentMethods: SelectOption[];
    urls: DonationUrls & {
        update: string;
        deleteConfirmation: string;
        exportPdf?: string;
    };
}

export default function DonationShow({
    item,
    funds,
    buddhists,
    events,
    charityActivities,
    statuses,
    paymentMethods,
    urls,
}: DonationShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.showDonationTitle', { name: item.donor_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationTitle', { name: item.donor_name })}
                    description={t('pageHeader.donationDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donations'), href: urls.index },
                        { label: item.donor_name },
                    ]}
                    actions={
                        urls.exportPdf ? (
                            <AppButton
                                component="a"
                                href={urls.exportPdf}
                                target="_blank"
                                rel="noopener noreferrer"
                                variant="default"
                                leftSection={<Icon name="fileText" size={17} />}
                            >
                                {t('donation.exportPdf')}
                            </AppButton>
                        ) : undefined
                    }
                />

                <DonationForm
                    item={item}
                    funds={funds}
                    buddhists={buddhists}
                    events={events}
                    charityActivities={charityActivities}
                    statuses={statuses}
                    paymentMethods={paymentMethods}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                    exportPdfUrl={urls.exportPdf}
                />
            </Stack>
        </AdminLayout>
    );
}
