import { useForm } from '@inertiajs/react';
import { useEffect, useRef, type SyntheticEvent } from 'react';

import type { FaqFormValues } from '@/features/admin/faqs/components/FaqForm/types';
import { getFaqFormData } from '@/features/admin/faqs/components/FaqForm/utils/getFaqFormData';
import type { FaqItem } from '@/features/admin/faqs/types';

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
    const form = useForm<FaqFormValues>(getFaqFormData(item));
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

        const latestData = getFaqFormData(currentItem);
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
