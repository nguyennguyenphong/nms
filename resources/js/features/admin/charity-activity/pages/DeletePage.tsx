import type {
    CharityActivity,
    CharityActivityUrls,
} from '@/features/admin/charity-activity/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface CharityActivityDeleteProps {
    item: CharityActivity;
    urls: CharityActivityUrls & { delete: string };
}

export default function DeletePage({
    item,
    urls,
}: CharityActivityDeleteProps) {
    const { t } = useTranslation();
    const title = t('pageHeader.deleteCharityActivityTitle', {
        name: item.title,
    });
    const description = t('pageHeader.deleteCharityActivityDescription', {
        name: item.title,
    });

    return (
        <AdminResourceDeletePage
            headTitle={title}
            pageTitle={title}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.charityActivity')}
            itemLabel={item.title}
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
