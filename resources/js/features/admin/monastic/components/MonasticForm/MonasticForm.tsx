import { Stack } from '@mantine/core';

import {
    MonasticInformationSection,
    MonasticLineageSection,
    MonasticMediaBioSection,
    MonasticSettingsSection,
} from '@/features/admin/monastic/components/MonasticForm/components';
import { useMonasticForm } from '@/features/admin/monastic/components/MonasticForm/hooks';
import type { MonasticFormProps } from '@/features/admin/monastic/components/MonasticForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function MonasticForm({
    item,
    users,
    genders,
    indexUrl,
    actionUrl,
    deleteUrl,
    searchUsersUrl,
}: MonasticFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useMonasticForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <MonasticInformationSection
                    value={form.data}
                    errors={form.errors}
                    users={users}
                    genders={genders}
                    monasticId={item?.id}
                    searchUsersUrl={searchUsersUrl}
                    onChange={form.setField}
                />

                <MonasticLineageSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <MonasticMediaBioSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <MonasticSettingsSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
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
