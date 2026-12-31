import type { Donation, DonationUrls } from '@/features/admin/donation/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface DonationDeleteProps {
    item: Donation;
    urls: DonationUrls & { delete: string };
}

export default function DeletePage({ item, urls }: DonationDeleteProps) {
    const { t } = useTranslation();
    const title = t('pageHeader.donationDeleteTitle', {
        name: item.donor_name,
    });
    const description = t('pageHeader.donationDeleteDescription', {
        name: item.donor_name,
    });

    return (
        <AdminResourceDeletePage
            headTitle={title}
            pageTitle={title}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.donations')}
            itemLabel={item.donor_name}
            alertTitle={title}
            alertMessage={description}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
