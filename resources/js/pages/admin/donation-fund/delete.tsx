import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    DonationFund,
    DonationFundUrls,
    RelatedDonationSummary,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface DonationFundDeleteProps {
    item: DonationFund;
    donations: RelatedDonationSummary[];
    urls: DonationFundUrls & { delete: string };
}

export default function DonationFundDelete({
    item,
    donations,
    urls,
}: DonationFundDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeFund() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.donationFundDeleteTitle', { name: item.fund_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.donationFundDeleteTitle', { name: item.fund_name })}
                    description={t('pageHeader.donationFundDeleteDescription', { name: item.fund_name })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.donationFunds'), href: urls.index },
                        { label: item.fund_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.donationFundDeleteTitle', { name: item.fund_name })}
                        >
                            {t('pageHeader.donationFundDeleteDescription', { name: item.fund_name })}
                        </FeedbackAlert>

                        <div>
                            <AppText variant="label" mb="xs">
                                {t('donationFund.deleteDonationsTitle', { name: item.fund_name })}
                            </AppText>
                            {donations.length > 0 ? (
                                <List size="sm" spacing="xs">
                                    {donations.map((donation) => (
                                        <List.Item key={donation.id}>{donation.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText variant="secondary">
                                    {t('donationFund.deleteDonationsEmpty', { name: item.fund_name })}
                                </AppText>
                            )}
                        </div>
                    </Stack>
                </SectionCard>

                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                />
            </Stack>

            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.fund_name })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeFund}
            />
        </AdminLayout>
    );
}
