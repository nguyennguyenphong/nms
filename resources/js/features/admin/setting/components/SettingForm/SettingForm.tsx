import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import { SettingInformationSection } from '@/features/admin/setting/components/SettingForm/components';
import { useSettingForm } from '@/features/admin/setting/components/SettingForm/hooks';
import type { SettingFormProps } from '@/features/admin/setting/components/SettingForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function SettingForm({
    item,
    groupOptions,
    typeOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: SettingFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useSettingForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <SettingInformationSection
                    item={item}
                    groupOptions={groupOptions}
                    typeOptions={typeOptions}
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setField}
                />

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
