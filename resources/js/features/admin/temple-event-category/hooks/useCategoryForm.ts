import { useEffect } from 'react';
import { useForm } from '@inertiajs/react';

import type { CategoryFormData, EventCategory } from '@/features/admin/temple-event-category/types';

import { getCategoryFormData } from '@/features/admin/temple-event-category/utils/categoryFormData';

export function useCategoryForm(item?: EventCategory) {
    const form = useForm<CategoryFormData>(getCategoryFormData(item));

    const { setData, setDefaults } = form;

    useEffect(() => {
        if (!item) {
            return;
        }

        const latestData = getCategoryFormData(item);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    return form;
}
