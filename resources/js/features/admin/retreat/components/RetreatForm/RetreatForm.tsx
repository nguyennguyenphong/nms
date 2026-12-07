import { Stack } from '@mantine/core';

import RetreatInformationSection from '@/features/admin/retreat/components/RetreatForm/components/RetreatInformationSection';
import RetreatMediaSection from '@/features/admin/retreat/components/RetreatForm/components/RetreatMediaSection';
import RetreatScheduleSection from '@/features/admin/retreat/components/RetreatForm/components/RetreatScheduleSection';
import useRetreatForm from '@/features/admin/retreat/components/RetreatForm/hooks/useRetreatForm';
import type {
    RetreatFormChange,
    RetreatFormProps,
} from '@/features/admin/retreat/types';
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
        form.setData(field, nextValue);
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
                    back={{ href: indexUrl, label: t('actions.back') }}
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
