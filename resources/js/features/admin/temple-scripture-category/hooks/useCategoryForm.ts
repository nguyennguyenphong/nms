import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

import type {
    CategoryFormData,
    ScriptureCategory,
} from '@/features/admin/temple-scripture-category/types';
import {
    getCategoryFormData,
    serializeCategoryFormData,
} from '@/features/admin/temple-scripture-category/utils/categoryFormData';

export default function useCategoryForm(item?: ScriptureCategory) {
    const form = useForm<CategoryFormData>(getCategoryFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform((data) => serializeCategoryFormData(data) as unknown as CategoryFormData);
    }, [transform]);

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
