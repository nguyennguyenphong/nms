import { Stack } from '@mantine/core';

import DonationForm from '@/features/admin/donation/components/DonationForm/DonationForm';
import type {
    BuddhistSelectOption,
    Donation,
    DonationFundOption,
    DonationPdfAssets,
    DonationTempleInfo,
    DonationUrls,
    SelectOption,
} from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationShowProps {
    item: Donation;
    templeInfo?: DonationTempleInfo | null;
    pdfAssets?: DonationPdfAssets;
    funds: DonationFundOption[];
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
    templeInfo,
    pdfAssets,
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
                />

                <DonationForm
                    item={item}
                    templeInfo={templeInfo}
                    pdfAssets={pdfAssets}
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
