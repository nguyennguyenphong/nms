import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { TempleHeroFormValues } from '@/features/admin/temple-heroes/components/TempleHeroForm/types';
import { getTempleHeroFormData } from '@/features/admin/temple-heroes/components/TempleHeroForm/utils/getTempleHeroFormData';
import type {
    TempleHeroItem,
    TempleHeroSlideItem,
} from '@/features/admin/temple-heroes/types';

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
    const form = useForm<TempleHeroFormValues>(getTempleHeroFormData(item));

    const handleAddSlide = () => {
        form.setData('items', [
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
        form.setData('items', next);
    };

    const handleRemoveSlide = (index: number) => {
        form.setData(
            'items',
            form.data.items.filter((_, idx) => idx !== index),
        );
    };

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            form.put(actionUrl);
            return;
        }
        form.post(actionUrl);
    };

    return {
        ...form,
        handleAddSlide,
        handleUpdateSlide,
        handleRemoveSlide,
        handleSubmit,
    };
}
