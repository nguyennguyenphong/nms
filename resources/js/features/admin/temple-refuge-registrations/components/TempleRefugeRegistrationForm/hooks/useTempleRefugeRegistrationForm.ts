import { useEffect, useRef } from 'react';

import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import { getTempleRefugeRegistrationFormData } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/utils/getTempleRefugeRegistrationFormData';
import { templeRefugeRegistrationSchema } from '@/features/admin/temple-refuge-registrations/schemas/templeRefugeRegistrationSchema';
import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleRefugeRegistrationFormOptions {
    item?: TempleRefugeRegistrationItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleRefugeRegistrationForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleRefugeRegistrationFormOptions) {
    const form = useValidatedInertiaForm<TempleRefugeRegistrationFormValues>({
        initialValues: getTempleRefugeRegistrationFormData(item),
        schema: templeRefugeRegistrationSchema,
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
        const latestData = getTempleRefugeRegistrationFormData(currentItem);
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
