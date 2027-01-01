import { useEffect, useRef } from 'react';

import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { getTempleRefugePeriodFormData } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/utils/getTempleRefugePeriodFormData';
import { templeRefugePeriodSchema } from '@/features/admin/temple-refuge-periods/schemas/templeRefugePeriodSchema';
import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleRefugePeriodFormOptions {
    item?: TempleRefugePeriodRecord;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleRefugePeriodForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleRefugePeriodFormOptions) {
    const form = useValidatedInertiaForm<TempleRefugePeriodFormValues>({
        initialValues: getTempleRefugePeriodFormData(item),
        schema: templeRefugePeriodSchema,
    });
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
        const latestData = getTempleRefugePeriodFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = form.submitWithValidation({
        actionUrl,
        method,
    });

    return {
        ...form,
        handleSubmit,
    };
}
