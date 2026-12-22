import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { TempleTagFormValues } from '@/features/admin/temple-tags/components/TempleTagForm/types';
import { getTempleTagFormData } from '@/features/admin/temple-tags/components/TempleTagForm/utils/getTempleTagFormData';
import type { TempleTagItem } from '@/features/admin/temple-tags/types';

interface UseTempleTagFormOptions {
    item?: TempleTagItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleTagForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleTagFormOptions) {
    const form = useForm<TempleTagFormValues>(getTempleTagFormData(item));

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
        handleSubmit,
    };
}
