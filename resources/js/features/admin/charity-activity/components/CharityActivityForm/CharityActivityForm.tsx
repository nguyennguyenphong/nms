import { Stack } from '@mantine/core';

import {
    ActivityConfigurationSection,
    ActivityInformationSection,
    ActivityMediaSection,
    ActivityScheduleSection,
    ActivitySeoSection,
} from '@/features/admin/charity-activity/components/CharityActivityForm/components';
import useCharityActivityForm from '@/features/admin/charity-activity/components/CharityActivityForm/hooks/useCharityActivityForm';
import type { CharityActivityFormProps } from '@/features/admin/charity-activity/components/CharityActivityForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function CharityActivityForm({
    item,
    funds,
    activityTypes,
    activityStatuses,
    availableTags,
    indexUrl,
    actionUrl,
    deleteUrl,
}: CharityActivityFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useCharityActivityForm({
        item,
        actionUrl,
    });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <ActivityInformationSection
                    value={form.data}
                    errors={form.errors}
                    funds={funds}
                    activityTypes={activityTypes}
                    availableTags={availableTags}
                    onChange={form.setData}
                />

                <ActivityScheduleSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <ActivityConfigurationSection
                    value={form.data}
                    errors={form.errors}
                    activityStatuses={activityStatuses}
                    onChange={form.setData}
                />

                <ActivityMediaSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <ActivitySeoSection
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
                    errors={{
                        ...form.errors,
                        meta_title:
                            form.errors.meta_title ??
                            (form.errors as Record<string, string>)['content_setting.meta_title'],
                        meta_slug:
                            form.errors.meta_slug ??
                            (form.errors as Record<string, string>)['content_setting.meta_slug'],
                        meta_description:
                            form.errors.meta_description ??
                            (form.errors as Record<string, string>)['content_setting.meta_description'],
                        meta_keywords:
                            form.errors.meta_keywords ??
                            (form.errors as Record<string, string>)['content_setting.meta_keywords'],
                        canonical_url:
                            form.errors.canonical_url ??
                            (form.errors as Record<string, string>)['content_setting.canonical_url'],
                    }}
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
