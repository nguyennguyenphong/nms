import { Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import {
    ScriptureConfigurationSection,
    ScriptureInformationSection,
    ScriptureMediaSection,
} from '@/features/admin/temple-scripture/components/ScriptureForm/components';
import { useScriptureForm } from '@/features/admin/temple-scripture/hooks';
import type { ScriptureFormProps } from '@/features/admin/temple-scripture/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function ScriptureForm({
    item,
    categories,
    indexUrl,
    actionUrl,
    deleteUrl,
}: ScriptureFormProps) {
    const { t } = useTranslation();
    const { form, submitForm, isUpdate } = useScriptureForm(item);

    function handleSubmit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        submitForm(actionUrl);
    }

    return (
        <form onSubmit={handleSubmit} noValidate>
            <Stack gap="md">
                <ScriptureInformationSection
                    data={form.data}
                    errors={form.errors}
                    categories={categories}
                    onChange={form.setData}
                    onClearError={(field) => form.clearErrors(field)}
                />

                <ScriptureMediaSection
                    data={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                    onClearError={(field) => form.clearErrors(field)}
                />

                <ScriptureConfigurationSection
                    data={form.data}
                    onChange={form.setData}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{
                        loading: form.processing,
                        label: isUpdate ? t('actions.update') : t('actions.create'),
                        type: 'submit',
                    }}
                    delete={
                        deleteUrl
                            ? {
                                  show: true,
                                  href: deleteUrl,
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
