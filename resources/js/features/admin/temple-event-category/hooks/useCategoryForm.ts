import { useEffect, useRef } from 'react';
import { useForm } from '@inertiajs/react';

import type { CategoryFormData, EventCategory } from '@/features/admin/temple-event-category/types';

import { getCategoryFormData } from '@/features/admin/temple-event-category/utils/categoryFormData';

export default function useCategoryForm(item?: EventCategory) {
    const form = useForm<CategoryFormData>(getCategoryFormData(item));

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

        const latestData = getCategoryFormData(currentItem);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    return form;
}
