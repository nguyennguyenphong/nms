import { lazy } from 'react';

import type {
    DonationFund,
    DonationFundUrls,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DonationFundShowProps {
    item: DonationFund;
    urls: DonationFundUrls & { update: string; deleteConfirmation: string };
}

const FundForm = lazy(
    () =>
        import(
            '@/features/admin/donation-fund/components/FundForm/FundForm'
        ),
);

export default function ShowPage({ item, urls }: DonationFundShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showDonationFundTitle', {
                name: item.fund_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.donationFundTitle', {
                        name: item.fund_name,
                    })}
                    description={t('pageHeader.donationFundDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.donationFunds'),
                            href: urls.index,
                        },
                        { label: item.fund_name },
                    ]}
                />

                <LazySection height={360}>
                    <FundForm
                        item={item}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
