import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    NewsCategory,
    NewsCategoryUrls,
    RelatedNewsSummary,
} from '@/features/admin/temple-news-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import AppText from '@/shared/ui/typography/AppText';

interface NewsCategoryDeleteProps {
    item: NewsCategory;
    newsItems: RelatedNewsSummary[];
    urls: NewsCategoryUrls & { delete: string };
}

export default function NewsCategoryDelete({
    item,
    newsItems,
    urls,
}: NewsCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t('pageHeader.templeNewsCategoryTitle', { name: item.news_category_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNewsCategoryDeleteTitle', { name: item.news_category_name })}
                    description={t('pageHeader.templeNewsCategoryDeleteDescription', { name: item.news_category_name })}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.newsCategories'), href: urls.index },
                        { label: item.news_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t('pageHeader.templeNewsCategoryDeleteTitle', { name: item.news_category_name })}
                        >
                            {t('pageHeader.templeNewsCategoryDeleteDescription', { name: item.news_category_name })}
                        </FeedbackAlert>
                        <div>
                            <AppText fw={600} mb="xs">{t('templeNewsCategory.templeNewsCategoryDeleteNews', { name: item.news_category_name })} ({newsItems.length})</AppText>
                            {newsItems.length > 0 ? (
                                <List withPadding>
                                    {newsItems.map((news) => (
                                        <List.Item key={news.id}>{news.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">{t('templeNewsCategory.templeNewsCategoryDeleteEmpty', { name: item.news_category_name })}</AppText>
                            )}
                        </div>
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: urls.index, label: t('actions.cancel') }}
                    save={false}
                    delete={{
                        show: true,
                        label: t('actions.delete'),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
            <ConfirmDialog
                opened={confirmOpened}
                title={t('overlay.modal.deleteTitle')}
                message={t('overlay.modal.deleteMessage', { name: item.news_category_name })}
                confirmLabel={t('actions.delete')}
                cancelLabel={t('actions.cancel')}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeCategory}
            />
        </AdminLayout>
    );
}
