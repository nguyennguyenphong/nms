import { useForm } from '@inertiajs/react';

import type {
    ScriptureFormData,
    TempleScripture,
} from '@/features/admin/temple-scripture/types';
import {
    getScriptureFormData,
    serializeScriptureFormData,
} from '@/features/admin/temple-scripture/utils/scriptureFormData';

export function useScriptureForm(item?: TempleScripture) {
    const isUpdate = Boolean(item);
    const form = useForm<ScriptureFormData>(getScriptureFormData(item));

    form.transform((data) => serializeScriptureFormData(data, isUpdate) as unknown as ScriptureFormData);

    const submitForm = (actionUrl: string) => {
        form.post(actionUrl, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    return {
        form,
        submitForm,
        isUpdate,
    };
}
