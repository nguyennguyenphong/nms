import { useForm } from '@inertiajs/react';
import { type SyntheticEvent, useEffect, useRef } from 'react';

import type { TempleRefugePeriodFormValues } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/types';
import { getTempleRefugePeriodFormData } from '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/utils/getTempleRefugePeriodFormData';
import type { TempleRefugePeriodRecord } from '@/features/admin/temple-refuge-periods/types';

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
    const form = useForm<TempleRefugePeriodFormValues>(
        getTempleRefugePeriodFormData(item),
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
        const latestData = getTempleRefugePeriodFormData(currentItem);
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
