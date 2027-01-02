import { useEffect, useRef } from 'react';

import { retreatCategorySchema } from '@/features/admin/retreat-category/schemas/retreatCategorySchema';
import type {
    RetreatCategory,
    RetreatCategoryFormData,
} from '@/features/admin/retreat-category/types';
import { getRetreatCategoryFormData } from '@/features/admin/retreat-category/utils/categoryFormData';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export default function useCategoryForm(item?: RetreatCategory) {
    const form = useValidatedInertiaForm<RetreatCategoryFormData>({
        initialValues: getRetreatCategoryFormData(item),
        schema: retreatCategorySchema,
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

        const latestData = getRetreatCategoryFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.version, setData, setDefaults]);

    return form;
}
