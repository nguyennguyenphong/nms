import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import TemplateContentSection from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateContentSection';
import TemplateInformationSection from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateInformationSection';
import TemplateVariablesSection from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/components/TemplateVariablesSection';
import useTempleNotificationTemplateForm from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/hooks/useTempleNotificationTemplateForm';
import type {
    TempleNotificationTemplateFormChange,
    TempleNotificationTemplateFormProps,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function TempleNotificationTemplateForm({
    item,
    channels,
    usedChannels,
    indexUrl,
    actionUrl,
    deleteUrl,
}: TempleNotificationTemplateFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useTempleNotificationTemplateForm({ item, actionUrl });

    const handleFieldChange: TempleNotificationTemplateFormChange = (field, value) => {
        form.setData((prev) => ({
            ...prev,
            [field]: value,
        }));
    };

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <TemplateInformationSection
                    value={form.data}
                    errors={form.errors}
                    channels={channels}
                    usedChannels={usedChannels}
                    onChange={handleFieldChange}
                />

                <TemplateContentSection
                    value={form.data}
                    errors={form.errors}
                    onChange={handleFieldChange}
                />

                <TemplateVariablesSection
                    value={form.data}
                    errors={form.errors as Partial<Record<string, string>>}
                    onChange={handleFieldChange}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.cancel') }}
                    save={{
                        label: item ? t('actions.update') : t('actions.create'),
                        loading: form.processing,
                    }}
                    delete={{
                        show: Boolean(item && deleteUrl),
                        label: t('actions.delete'),
                        onClick: () => {
                            if (deleteUrl) {
                                router.visit(deleteUrl);
                            }
                        },
                    }}
                    scrollTopLabel={t("actions.scrollToTop")}
                />
            </Stack>
        </form>
    );
}
