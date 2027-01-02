import type {
    CampaignUrls,
    TempleNotificationCampaign,
} from '@/features/admin/temple-notification-campaign/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleNotificationCampaignDeleteProps {
    item: TempleNotificationCampaign;
    urls: CampaignUrls & { delete: string };
}

export default function TempleNotificationCampaignDeletePage({
    item,
    urls,
}: TempleNotificationCampaignDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('layout.sidebar.deleteNotificationCampaignTitle', {
                name: item.title,
            })}
            pageTitle={t('pageHeader.templeNotificationCampaignDeleteTitle')}
            pageDescription={t(
                'pageHeader.templeNotificationCampaignDeleteDescription',
                { name: item.title },
            )}
            moduleLabel={t(
                'pageHeader.breadcrumbs.templeNotificationCampaign',
            )}
            itemLabel={item.title}
            alertMessage={t(
                'pageHeader.templeNotificationCampaignDeleteDescription',
                { name: item.title },
            )}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
