import { useEffect, useRef } from 'react';

import type { FaqFormValues } from '@/features/admin/faqs/components/FaqForm/types';
import { getFaqFormData } from '@/features/admin/faqs/components/FaqForm/utils/getFaqFormData';
import { faqsSchema } from '@/features/admin/faqs/schemas/faqsSchema';
import type { FaqItem } from '@/features/admin/faqs/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseFaqFormOptions {
    item?: FaqItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useFaqForm({
    item,
    actionUrl,
    method = 'post',
}: UseFaqFormOptions) {
    const form = useValidatedInertiaForm<FaqFormValues>({
        initialValues: getFaqFormData(item),
        schema: faqsSchema,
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

        const latestData = getFaqFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = submitWithValidation({
        actionUrl,
        method,
        visitOptions: { preserveScroll: true },
    });

    return {
        ...form,
        handleSubmit,
    };
}
