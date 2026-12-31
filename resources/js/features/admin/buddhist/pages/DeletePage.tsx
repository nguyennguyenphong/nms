import type { BuddhistItem, BuddhistUrls } from '@/features/admin/buddhist/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface BuddhistDeleteProps {
    item: BuddhistItem;
    urls: BuddhistUrls & { delete: string };
}

export default function DeletePage({ item, urls }: BuddhistDeleteProps) {
    const { t } = useTranslation();
    const description = t('pageHeader.buddhistDeleteDescription', {
        name: item.full_name,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.buddhistDeleteTitle')}
            pageTitle={t('pageHeader.buddhistDeleteTitle')}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.buddhists')}
            itemLabel={item.full_name}
            itemDescription={item.dharma_name}
            alertTitle={t('pageHeader.buddhistDeleteTitle')}
            alertMessage={description}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
