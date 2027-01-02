import { useEffect, useRef } from 'react';

import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import { getExportTemplateFormData } from '@/features/admin/export-templates/components/ExportTemplateForm/utils/getExportTemplateFormData';
import { exportTemplateFormSchema } from '@/features/admin/export-templates/schemas/exportTemplatesSchema';
import type { ExportTemplateItem } from '@/features/admin/export-templates/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseExportTemplateFormOptions {
    item?: ExportTemplateItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useExportTemplateForm({
    item,
    actionUrl,
    method = 'post',
}: UseExportTemplateFormOptions) {
    const form = useValidatedInertiaForm<ExportTemplateFormValues>({
        initialValues: getExportTemplateFormData(item),
        schema: exportTemplateFormSchema,
    });
    const { setData, setDefaults, clearClientErrors } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }
        const latestData = getExportTemplateFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
        clearClientErrors();
    }, [clearClientErrors, item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = form.submitWithValidation({
        actionUrl,
        method,
    });

    return {
        ...form,
        handleSubmit,
    };
}
