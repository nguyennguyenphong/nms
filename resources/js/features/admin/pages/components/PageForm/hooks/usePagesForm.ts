import { useEffect, useRef } from 'react';

import type { PageFormData } from '@/features/admin/pages/components/PageForm/types';
import { getPageFormData } from '@/features/admin/pages/components/PageForm/utils/getPageFormData';
import { pagesSchema } from '@/features/admin/pages/schemas/pagesSchema';
import type { PageItem } from '@/features/admin/pages/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UsePageFormOptions {
    item?: PageItem | null;
    actionUrl: string;
}

export function usePagesForm({ item, actionUrl }: UsePageFormOptions) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<PageFormData>({
        initialValues: getPageFormData(item),
        schema: pagesSchema,
    });
    const { setData, setDefaults, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getPageFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, item?.version, setData, setDefaults]);

    const submit = submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
        visitOptions: { preserveScroll: true },
    });

    return { form, submit, isUpdate };
}
