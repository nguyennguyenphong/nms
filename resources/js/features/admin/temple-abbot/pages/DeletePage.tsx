import type {
    TempleAbbotItem,
    TempleAbbotUrls,
} from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

export interface TempleAbbotDeleteProps {
    item: TempleAbbotItem;
    urls: TempleAbbotUrls & { delete: string };
}

export default function TempleAbbotDeletePage({
    item,
    urls,
}: TempleAbbotDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.templeAbbotDeleteTitle')}
            pageDescription={t('pageHeader.templeAbbotDeleteDescription', {
                name: item.dharma_name,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.templeAbbots')}
            itemLabel={item.dharma_name}
            itemDescription={item.full_name || item.tenure || undefined}
            alertMessage={t('pageHeader.templeAbbotDeleteDescription', {
                name: item.dharma_name,
            })}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
