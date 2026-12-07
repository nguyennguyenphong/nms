import { Stack } from '@mantine/core';

import {
    RetreatInformationSection,
    RetreatMediaSection,
    RetreatScheduleSection,
} from '@/features/admin/retreat/components/RetreatForm/components';
import { useRetreatForm } from '@/features/admin/retreat/components/RetreatForm/hooks';
import type {
    RetreatFormChange,
    RetreatFormProps,
} from '@/features/admin/retreat/components/RetreatForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function RetreatForm({
    item,
    categories,
    retreatStatuses,
    indexUrl,
    actionUrl,
    deleteUrl,
}: RetreatFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useRetreatForm({ item, actionUrl });

    const handleFieldChange: RetreatFormChange = (field, nextValue) => {
        form.setData((current) => ({
            ...current,
            [field]: nextValue,
        }));
        if (form.errors[field]) {
            form.clearErrors(field);
        }
    };

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <RetreatInformationSection
                    value={form.data}
                    errors={form.errors}
                    categories={categories}
                    retreatStatuses={retreatStatuses}
                    onChange={handleFieldChange}
                />

                <RetreatScheduleSection
                    value={form.data}
                    errors={form.errors}
                    onChange={handleFieldChange}
                />

                <RetreatMediaSection
                    value={form.data}
                    errors={form.errors}
                    onChange={handleFieldChange}
                />

                <AppActions
                    back={{ href: indexUrl, label: t('actions.backToList') }}
                    save={{
                        label: item ? t('actions.update') : t('actions.create'),
                        loading: form.processing,
                        disabled: form.processing,
                    }}
                    delete={
                        item && deleteUrl
                            ? {
                                show: true,
                                href: deleteUrl,
                                label: t('actions.delete'),
                            }
                            : undefined
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
