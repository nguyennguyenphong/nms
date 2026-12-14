import { Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import {
    DharmaVoiceConfigSection,
    DharmaVoiceInfoSection,
    DharmaVoiceMediaSection,
} from '@/features/admin/dharma-voice/components/DharmaVoiceForm/components';
import { useDharmaVoiceForm } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/hooks';
import type { DharmaVoiceFormProps } from '@/features/admin/dharma-voice/components/DharmaVoiceForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function DharmaVoiceForm({
    item,
    categories,
    monastics,
    mediaTypes,
    statuses,
    indexUrl,
    actionUrl,
    deleteUrl,
}: DharmaVoiceFormProps) {
    const { t } = useTranslation();
    const form = useDharmaVoiceForm(item);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.transform((data) => ({
                ...data,
                _method: 'put',
            }));
            form.post(actionUrl, {
                forceFormData: true,
                preserveScroll: true,
            });
            return;
        }

        form.transform((data) => data);
        form.post(actionUrl, {
            forceFormData: true,
            preserveScroll: true,
        });
    }

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <DharmaVoiceInfoSection
                    form={form}
                    categories={categories}
                    monastics={monastics}
                />
                <DharmaVoiceMediaSection
                    form={form}
                    mediaTypes={mediaTypes}
                />
                <DharmaVoiceConfigSection
                    form={form}
                    statuses={statuses}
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
