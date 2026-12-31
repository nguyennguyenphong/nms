import { usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import DonationExportPdfModal from '@/features/admin/donation/components/DonationExportPdfModal/DonationExportPdfModal';
import {
    DonationAssociationSection,
    DonationDonorSection,
    DonationTransactionSection,
} from '@/features/admin/donation/components/DonationForm/components';
import { useDonationForm } from '@/features/admin/donation/hooks';
import type { DonationFormProps } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function DonationForm({
    item,
    templeInfo,
    pdfAssets,
    funds,
    buddhists,
    events,
    charityActivities,
    statuses,
    paymentMethods,
    indexUrl,
    actionUrl,
    deleteUrl,
    exportPdfUrl,
}: DonationFormProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();
    const [exportModalOpen, setExportModalOpen] = useState(false);
    const activeFund = funds.find((fund) => fund.is_active);
    const defaultFundId = activeFund ? String(activeFund.id) : '';
    const { form, createSubmitHandler } = useDonationForm(item, defaultFundId);
    const handleSubmit = createSubmitHandler(actionUrl);

    return (
        <form onSubmit={handleSubmit} noValidate>
            <Stack gap="md">
                <DonationDonorSection
                    data={form.data}
                    errors={form.errors}
                    buddhists={buddhists}
                    onChange={form.setField}
                />

                <DonationTransactionSection
                    data={form.data}
                    errors={form.errors}
                    funds={funds}
                    paymentMethods={paymentMethods}
                    onChange={form.setField}
                />

                <DonationAssociationSection
                    data={form.data}
                    errors={form.errors}
                    events={events}
                    charityActivities={charityActivities}
                    statuses={statuses}
                    onChange={form.setField}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    delete={
                        item && deleteUrl
                            ? {
                                  show: true,
                                  href: deleteUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    exportPdf={
                        item && exportPdfUrl
                            ? {
                                  show: true,
                                  onClick: () => setExportModalOpen(true),
                                  label: t('donation.exportPdf'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            {item && exportPdfUrl && (
                <DonationExportPdfModal
                    opened={exportModalOpen}
                    onClose={() => setExportModalOpen(false)}
                    item={item}
                    templeInfo={templeInfo}
                    pdfAssets={pdfAssets}
                    exportPdfUrl={exportPdfUrl}
                    locale={locale}
                />
            )}
        </form>
    );
}
