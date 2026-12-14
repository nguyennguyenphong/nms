import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

import type {
    RetreatCategory,
    RetreatCategoryFormData,
} from '@/features/admin/retreat-category/types';
import { getRetreatCategoryFormData } from '@/features/admin/retreat-category/utils/categoryFormData';

export default function useCategoryForm(item?: RetreatCategory) {
    const form = useForm<RetreatCategoryFormData>(getRetreatCategoryFormData(item));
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

        const latestData = getRetreatCategoryFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.version, setData, setDefaults]);

    return form;
}
