import { type SyntheticEvent, useEffect, useRef } from 'react';

import type { TempleAchievementFormValues } from '@/features/admin/temple-achievements/components/TempleAchievementForm/types';
import { getTempleAchievementFormData } from '@/features/admin/temple-achievements/components/TempleAchievementForm/utils/getTempleAchievementFormData';
import { templeAchievementSchema } from '@/features/admin/temple-achievements/schemas/templeAchievementSchema';
import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleAchievementFormOptions {
    item?: TempleAchievementItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleAchievementForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleAchievementFormOptions) {
    const form = useValidatedInertiaForm<TempleAchievementFormValues>({
        initialValues: getTempleAchievementFormData(item),
        schema: templeAchievementSchema,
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
        const latestData = getTempleAchievementFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (form.processing || !form.validate()) {
            return;
        }
        if (method === 'put') {
            form.transform((data) => ({
                ...data,
                _method: 'put',
            }));
        }
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    };

    return {
        ...form,
        handleSubmit,
    };
}
