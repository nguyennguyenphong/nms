import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';
import { getTempleMenuFormData } from '@/features/admin/temple-menus/components/TempleMenuForm/utils/getTempleMenuFormData';
import type { TempleMenuItem } from '@/features/admin/temple-menus/types';

interface UseTempleMenuFormOptions {
    item?: TempleMenuItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleMenuForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleMenuFormOptions) {
    const form = useForm<TempleMenuFormValues>(getTempleMenuFormData(item));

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
