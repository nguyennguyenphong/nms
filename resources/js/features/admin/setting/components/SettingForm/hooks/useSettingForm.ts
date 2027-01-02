import { useMemo } from 'react';

import type { SettingFormData } from '@/features/admin/setting/components/SettingForm/types';
import { getSettingFormData } from '@/features/admin/setting/components/SettingForm/utils/getSettingFormData';
import { createSettingFormSchema } from '@/features/admin/setting/schemas/settingSchema';
import type { SettingItem } from '@/features/admin/setting/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseSettingFormOptions {
    item?: SettingItem | null;
    actionUrl: string;
}

export function useSettingForm({ item, actionUrl }: UseSettingFormOptions) {
    const isUpdate = Boolean(item);
    const hasExistingSecret = Boolean(item?.has_secret);
    const schema = useMemo(
        () => createSettingFormSchema(hasExistingSecret),
        [hasExistingSecret],
    );

    const form = useValidatedInertiaForm<SettingFormData>({
        initialValues: getSettingFormData(item),
        schema,
    });

    const submit = form.submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
    });

    return { form, submit, isUpdate };
}
