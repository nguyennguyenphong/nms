import { lazy } from 'react';

import type { DonationFundUrls } from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundCreateProps {
    urls: DonationFundUrls & { store: string };
}

const FundForm = lazy(
    () =>
        import(
            '@/features/admin/donation-fund/components/FundForm/FundForm'
        ),
);

export default function CreatePage({ urls }: DonationFundCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.donationFundsCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.donationFundCreateTitle')}
                    description={t('pageHeader.donationFundCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.donationFunds'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createDonationFund',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <FundForm indexUrl={urls.index} actionUrl={urls.store} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
