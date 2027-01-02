import type {
    TempleEvent,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleEventDeleteProps {
    item: TempleEvent;
    urls: TempleEventUrls & { delete: string };
}

export default function TempleEventDeletePage({
    item,
    urls,
}: TempleEventDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.deleteEventTitle', { name: item.title })}
            pageDescription={t('pageHeader.deleteEventDescription', {
                name: item.title,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.templeEvent')}
            itemLabel={item.title}
            alertMessage={t('pageHeader.deleteEventDescription', {
                name: item.title,
            })}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
