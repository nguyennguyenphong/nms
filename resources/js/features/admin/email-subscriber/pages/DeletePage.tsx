import type {
    EmailSubscriberItem,
    EmailSubscriberUrls,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';

interface EmailSubscriberDeleteProps {
    item: EmailSubscriberItem;
    urls: EmailSubscriberUrls & { delete: string };
}

export default function DeletePage({
    item,
    urls,
}: EmailSubscriberDeleteProps) {
    const { t } = useTranslation();
    const description = t('pageHeader.emailSubscriberDeleteDescription', {
        name: item.email,
    });

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.emailSubscriberDeleteTitle')}
            pageTitle={t('pageHeader.emailSubscriberDeleteTitle')}
            pageDescription={description}
            moduleLabel={t('pageHeader.breadcrumbs.emailSubscribers')}
            itemLabel={item.email}
            itemDescription={item.name}
            alertTitle={t('pageHeader.emailSubscriberDeleteTitle')}
            alertMessage={description}
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
