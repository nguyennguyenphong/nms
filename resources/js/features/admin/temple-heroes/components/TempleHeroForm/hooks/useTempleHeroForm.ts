import { useEffect, useRef, type SyntheticEvent } from 'react';

import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import { getTempleHeroFormData } from '@/features/admin/temple-heroes/components/TempleHeroForm/utils/getTempleHeroFormData';
import { templeHeroSchema } from '@/features/admin/temple-heroes/schemas/templeHeroSchema';
import type {
    TempleHeroItem,
    TempleHeroSlideItem,
} from '@/features/admin/temple-heroes/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleHeroFormOptions {
    item?: TempleHeroItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleHeroForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleHeroFormOptions) {
    const form = useValidatedInertiaForm<TempleHeroFormValues>({
        initialValues: getTempleHeroFormData(item),
        schema: templeHeroSchema,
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

        const latestData = getTempleHeroFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.updated_at, setData, setDefaults]);

    const handleAddSlide = () => {
        form.setField('items', [
            ...form.data.items,
            { title: '', subtitle: '', image: '', link: '' },
        ]);
    };

    const handleUpdateSlide = (
        index: number,
        key: keyof TempleHeroSlideItem,
        value: string,
    ) => {
        const next = form.data.items.map((slide, idx) =>
            idx === index ? { ...slide, [key]: value } : slide,
        );
        form.setField('items', next);
    };

    const handleRemoveSlide = (index: number) => {
        form.setField(
            'items',
            form.data.items.filter((_, idx) => idx !== index),
        );
    };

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
        handleAddSlide,
        handleUpdateSlide,
        handleRemoveSlide,
        handleSubmit,
    };
}
