import { useForm } from '@inertiajs/react';
import { type SyntheticEvent, useEffect, useRef } from 'react';

import type { ExportTemplateFormValues } from '@/features/admin/export-templates/components/ExportTemplateForm/types';
import { getExportTemplateFormData } from '@/features/admin/export-templates/components/ExportTemplateForm/utils/getExportTemplateFormData';
import type { ExportTemplateItem } from '@/features/admin/export-templates/types';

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
    const form = useForm<ExportTemplateFormValues>(
        getExportTemplateFormData(item),
    );
    const { setData, setDefaults } = form;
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
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            form.put(actionUrl, { preserveScroll: true });
            return;
        }
        form.post(actionUrl, { preserveScroll: true });
    };

    return {
        ...form,
        handleSubmit,
    };
}
