import { List } from '@mantine/core';

import type {
    NewsCategory,
    NewsCategoryUrls,
    RelatedNewsSummary,
} from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface NewsCategoryDeleteProps {
    item: NewsCategory;
    newsItems: RelatedNewsSummary[];
    urls: NewsCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    newsItems,
    urls,
}: NewsCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.templeNewsCategoryTitle', {
                name: item.news_category_name,
            })}
            pageTitle={t('pageHeader.templeNewsCategoryDeleteTitle', {
                name: item.news_category_name,
            })}
            pageDescription={t('pageHeader.templeNewsCategoryDeleteDescription', {
                name: item.news_category_name,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.newsCategories')}
            itemLabel={item.news_category_name}
            alertTitle={t('pageHeader.templeNewsCategoryDeleteTitle', {
                name: item.news_category_name,
            })}
            alertMessage={t('pageHeader.templeNewsCategoryDeleteDescription', {
                name: item.news_category_name,
            })}
            confirmTitle={t('overlay.modal.deleteTitle')}
            confirmMessage={t('overlay.modal.deleteMessage', {
                name: item.news_category_name,
            })}
            details={
                <div>
                    <AppText fw={600} mb="xs">
                        {t('templeNewsCategory.templeNewsCategoryDeleteNews', {
                            name: item.news_category_name,
                        })}{' '}
                        ({newsItems.length})
                    </AppText>
                    {newsItems.length > 0 ? (
                        <List withPadding>
                            {newsItems.map((news) => (
                                <List.Item key={news.id}>{news.title}</List.Item>
                            ))}
                        </List>
                    ) : (
                        <AppText size="sm" c="dimmed">
                            {t('templeNewsCategory.templeNewsCategoryDeleteEmpty', {
                                name: item.news_category_name,
                            })}
                        </AppText>
                    )}
                </div>
            }
            urls={{
                index: urls.index,
                delete: urls.delete,
            }}
        />
    );
}
