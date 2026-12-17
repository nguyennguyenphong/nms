import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { SettingFormData } from '@/features/admin/setting/components/SettingForm/types';
import { getSettingFormData } from '@/features/admin/setting/components/SettingForm/utils/getSettingFormData';
import type { SettingItem } from '@/features/admin/setting/types';

interface UseSettingFormOptions {
    item?: SettingItem | null;
    actionUrl: string;
}

export function useSettingForm({ item, actionUrl }: UseSettingFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<SettingFormData>(getSettingFormData(item));

    const submit = (event: SyntheticEvent<HTMLFormElement>) => {
        event.preventDefault();
        if (isUpdate) {
            form.put(actionUrl, { preserveScroll: true });
        } else {
            form.post(actionUrl, { preserveScroll: true });
        }
    };

    return { form, submit, isUpdate };
}
