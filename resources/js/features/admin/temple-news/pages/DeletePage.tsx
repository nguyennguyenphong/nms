import type {
    TempleNews,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import { AdminResourceDeletePage, AppText } from '@/shared/ui';

export interface TempleNewsDeleteProps {
    item: TempleNews;
    urls: TempleNewsUrls & { delete: string };
}

export default function TempleNewsDeletePage({
    item,
    urls,
}: TempleNewsDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={item.title}
            pageTitle={t('pageHeader.deleteNewsTitle')}
            pageDescription={t('pageHeader.deleteNewsDescription', {
                name: item.title,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.templeNews')}
            itemLabel={item.title}
            alertMessage={t('pageHeader.deleteNewsDescription', {
                name: item.title,
            })}
            details={
                <>
                    <AppText size="sm" c="dimmed">
                        {t('templeNews.newsTitle')}:{' '}
                        <strong>{item.title}</strong>
                    </AppText>
                    {item.category_name && (
                        <AppText size="sm" c="dimmed">
                            {t('templeNews.newsCategory')}: {item.category_name}
                        </AppText>
                    )}
                </>
            }
            urls={urls}
        />
    );
}
