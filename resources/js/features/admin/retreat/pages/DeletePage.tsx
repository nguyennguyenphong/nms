import type {
    Retreat,
    RetreatUrls,
} from '@/features/admin/retreat/types';
import { useTranslation } from '@/shared/i18n';
import { AdminResourceDeletePage, AppText } from '@/shared/ui';

export interface RetreatDeleteProps {
    item: Retreat;
    urls: RetreatUrls & { delete: string };
}

export default function RetreatDeletePage({
    item,
    urls,
}: RetreatDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            pageTitle={t('pageHeader.deleteRetreatTitle')}
            pageDescription={t('pageHeader.deleteRetreatDescription')}
            moduleLabel={t('pageHeader.breadcrumbs.retreat')}
            itemLabel={item.retreat_name}
            alertMessage={t('pageHeader.deleteRetreatDescription')}
            details={
                <AppText size="sm" c="dimmed">
                    {t('retreat.retreatName')}:{' '}
                    <strong>{item.retreat_name}</strong>
                </AppText>
            }
            urls={{
                index: urls.index,
                show: item.detail_url,
                delete: urls.delete,
            }}
        />
    );
}
