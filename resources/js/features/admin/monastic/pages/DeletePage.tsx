import type {
    MonasticItem,
    MonasticUrls,
} from '@/features/admin/monastic/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface MonasticDeleteProps {
    item: MonasticItem;
    urls: MonasticUrls & { delete: string };
}

export default function DeletePage({ item, urls }: MonasticDeleteProps) {
    const { t } = useTranslation();
    const description = t('pageHeader.monasticDeleteDescription', {
        name: item.dharma_name,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.monasticDeleteTitle')}
            pageTitle={t('pageHeader.monasticDeleteTitle')}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.monastics')}
            itemLabel={item.dharma_name}
            itemDescription={item.full_name || item.rank_title}
            alertTitle={t('pageHeader.monasticDeleteTitle')}
            alertMessage={description}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
