import { Stack } from '@mantine/core';
import type { FormEvent } from 'react';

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
    const { t } = useTranslation();
    const activeFund = funds.find((fund) => fund.is_active);
    const defaultFundId = activeFund ? String(activeFund.id) : '';
    const { form, submitForm } = useDonationForm(item, defaultFundId);

    function handleSubmit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();
        submitForm(actionUrl);
    }

    return (
        <form onSubmit={handleSubmit} noValidate>
            <Stack gap="md">
                <DonationDonorSection
                    data={form.data}
                    errors={form.errors}
                    buddhists={buddhists}
                    onChange={form.setData}
                />

                <DonationTransactionSection
                    data={form.data}
                    errors={form.errors}
                    funds={funds}
                    paymentMethods={paymentMethods}
                    onChange={form.setData}
                />

                <DonationAssociationSection
                    data={form.data}
                    errors={form.errors}
                    events={events}
                    charityActivities={charityActivities}
                    statuses={statuses}
                    onChange={form.setData}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t('actions.delete') }
                            : false
                    }
                    exportPdf={
                        item && exportPdfUrl
                            ? { show: true, href: exportPdfUrl, label: t('donation.exportPdf') }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
