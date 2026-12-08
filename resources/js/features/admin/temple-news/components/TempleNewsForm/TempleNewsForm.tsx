import { Stack } from '@mantine/core';

import {
    NewsConfigurationSection,
    NewsInformationSection,
    NewsMediaSection,
    NewsSeoSection,
} from '@/features/admin/temple-news/components/TempleNewsForm/components';
import { useTempleNewsForm } from '@/features/admin/temple-news/components/TempleNewsForm/hooks';
import type { TempleNewsFormProps } from '@/features/admin/temple-news/components/TempleNewsForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleNewsForm({
    item,
    categories,
    newsStatuses,
    newsPriorities,
    indexUrl,
    actionUrl,
    deleteUrl,
}: TempleNewsFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleNewsForm({ item, actionUrl });
    const rawErrors = form.errors as Record<string, string>;

    const seoErrors = {
        meta_title: form.errors.meta_title ?? rawErrors['content_setting.meta_title'],
        meta_slug: form.errors.meta_slug ?? rawErrors['content_setting.meta_slug'],
        meta_description:
            form.errors.meta_description ?? rawErrors['content_setting.meta_description'],
        meta_keywords: form.errors.meta_keywords ?? rawErrors['content_setting.meta_keywords'],
        canonical_url: form.errors.canonical_url ?? rawErrors['content_setting.canonical_url'],
    };

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <NewsInformationSection
                    value={form.data}
                    errors={form.errors}
                    categories={categories}
                    onChange={form.setData}
                />

                <NewsConfigurationSection
                    value={form.data}
                    errors={form.errors}
                    newsStatuses={newsStatuses}
                    newsPriorities={newsPriorities}
                    onChange={form.setData}
                />

                <NewsMediaSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <NewsSeoSection
                    value={{
                        meta_title: form.data.meta_title,
                        meta_slug: form.data.meta_slug,
                        meta_description: form.data.meta_description,
                        meta_keywords: form.data.meta_keywords,
                        canonical_url: form.data.canonical_url,
                    }}
                    onChange={(value) => {
                        form.setData((current) => ({
                            ...current,
                            ...value,
                        }));
                    }}
                    errors={seoErrors}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{ loading: form.processing, label: t('actions.save') }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t('actions.delete') }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
