import { List } from '@mantine/core';

import type {
    DonationFund,
    DonationFundUrls,
    RelatedDonationSummary,
} from '@/features/admin/donation-fund/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface DonationFundDeleteProps {
    item: DonationFund;
    donations: RelatedDonationSummary[];
    urls: DonationFundUrls & { delete: string };
}

export default function DeletePage({
    item,
    donations,
    urls,
}: DonationFundDeleteProps) {
    const { t } = useTranslation();
    const title = t('pageHeader.donationFundDeleteTitle', {
        name: item.fund_name,
    });
    const description = t('pageHeader.donationFundDeleteDescription', {
        name: item.fund_name,
    });

    return (
        <AdminResourceDeletePage
            headTitle={title}
            pageTitle={title}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.donationFunds')}
            itemLabel={item.fund_name}
            alertTitle={title}
            alertMessage={description}
            details={
                <div>
                    <AppText variant="label" mb="xs">
                        {t('donationFund.deleteDonationsTitle', {
                            name: item.fund_name,
                        })}
                    </AppText>
                    {donations.length > 0 ? (
                        <List size="sm" spacing="xs">
                            {donations.map((donation) => (
                                <List.Item key={donation.id}>
                                    {donation.title}
                                </List.Item>
                            ))}
                        </List>
                    ) : (
                        <AppText variant="secondary">
                            {t('donationFund.deleteDonationsEmpty', {
                                name: item.fund_name,
                            })}
                        </AppText>
                    )}
                </div>
            }
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
