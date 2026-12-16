import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { PermissionFormData } from '@/features/admin/permission/components/PermissionForm/types';
import { getPermissionFormData } from '@/features/admin/permission/components/PermissionForm/utils/getPermissionFormData';
import type { PermissionItem } from '@/features/admin/permission/types';

interface UsePermissionFormOptions {
    item?: PermissionItem | null;
    actionUrl: string;
}

export function usePermissionForm({
    item,
    actionUrl,
}: UsePermissionFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<PermissionFormData>(getPermissionFormData(item));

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
