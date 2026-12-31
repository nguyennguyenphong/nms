import { useEffect } from 'react';

import { templeScriptureSchema } from '@/features/admin/temple-scripture/schemas/templeScriptureSchema';
import type {
    ScriptureFormData,
    TempleScripture,
} from '@/features/admin/temple-scripture/types';
import {
    getScriptureFormData,
    serializeScriptureFormData,
} from '@/features/admin/temple-scripture/utils/scriptureFormData';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export function useScriptureForm(item?: TempleScripture) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<ScriptureFormData>({
        initialValues: getScriptureFormData(item),
        schema: templeScriptureSchema,
    });
    const { transform } = form;

    useEffect(() => {
        transform(
            (data) =>
                serializeScriptureFormData(
                    data,
                    isUpdate,
                ) as unknown as ScriptureFormData,
        );
    }, [isUpdate, transform]);

    const submitForm = (actionUrl: string) => {
        if (form.processing || !form.validate()) {
            return;
        }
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
