import type {
    LogUrls,
    TempleNotificationLog,
} from '@/features/admin/temple-notification-log/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleNotificationLogDeleteProps {
    item: TempleNotificationLog;
    urls: LogUrls & { delete: string };
}

export default function TempleNotificationLogDeletePage({
    item,
    urls,
}: TempleNotificationLogDeleteProps) {
    const { t } = useTranslation();
    const displayName =
        item.recipient_email || item.recipient_phone || `#${item.id}`;

    return (
        <AdminResourceDeletePage
            headTitle={t('layout.sidebar.deleteNotificationLogTitle', {
                name: displayName,
            })}
            pageTitle={t('pageHeader.templeNotificationLogDeleteTitle')}
            pageDescription={t(
                'pageHeader.templeNotificationLogDeleteDescription',
                { name: displayName },
            )}
            moduleLabel={t('pageHeader.breadcrumbs.templeNotificationLog')}
            itemLabel={displayName}
            alertMessage={t(
                'pageHeader.templeNotificationLogDeleteDescription',
                { name: displayName },
            )}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
