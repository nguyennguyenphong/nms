import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { PageFormData } from '@/features/admin/pages/components/PageForm/types';
import { getPageFormData } from '@/features/admin/pages/components/PageForm/utils/getPageFormData';
import type { PageItem } from '@/features/admin/pages/types';

interface UsePageFormOptions {
    item?: PageItem | null;
    actionUrl: string;
}

export function usePagesForm({
    item,
    actionUrl,
}: UsePageFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<PageFormData>(getPageFormData(item));

    const submit = (event: SyntheticEvent<HTMLFormElement>) => {
        event.preventDefault();
        if (isUpdate) {
            form.put(actionUrl, { preserveScroll: true });
        } else {
            form.post(actionUrl, { preserveScroll: true });
        }
    };

    return { form, submit, isUpdate };
}
