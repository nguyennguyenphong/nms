import { useForm } from '@inertiajs/react';
import { type SyntheticEvent, useEffect, useRef } from 'react';

import type { TempleAchievementFormValues } from '@/features/admin/temple-achievements/components/TempleAchievementForm/types';
import { getTempleAchievementFormData } from '@/features/admin/temple-achievements/components/TempleAchievementForm/utils/getTempleAchievementFormData';
import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';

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
    const form = useForm<TempleAchievementFormValues>(
        getTempleAchievementFormData(item),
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
        const latestData = getTempleAchievementFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            form.transform((data) => ({
                ...data,
                _method: 'put',
            }));
            form.post(actionUrl, { preserveScroll: true, forceFormData: true });
            return;
        }
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    };

    return {
        ...form,
        handleSubmit,
    };
}
