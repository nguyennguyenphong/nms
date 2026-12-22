import { useForm } from '@inertiajs/react';
import { type SyntheticEvent, useEffect, useRef } from 'react';

import type { TempleRefugeRegistrationFormValues } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/types';
import { getTempleRefugeRegistrationFormData } from '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/utils/getTempleRefugeRegistrationFormData';
import type { TempleRefugeRegistrationItem } from '@/features/admin/temple-refuge-registrations/types';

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
    const form = useForm<TempleRefugeRegistrationFormValues>(
        getTempleRefugeRegistrationFormData(item),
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
        const latestData = getTempleRefugeRegistrationFormData(currentItem);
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
