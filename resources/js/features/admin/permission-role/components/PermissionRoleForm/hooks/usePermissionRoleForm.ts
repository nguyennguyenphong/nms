import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { PermissionRoleFormData } from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import { getPermissionRoleFormData } from '@/features/admin/permission-role/components/PermissionRoleForm/utils/getPermissionRoleFormData';
import type { PermissionRoleItem } from '@/features/admin/permission-role/types';

interface UsePermissionRoleFormOptions {
    item?: PermissionRoleItem | null;
    actionUrl: string;
}

export function usePermissionRoleForm({
    item,
    actionUrl,
}: UsePermissionRoleFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<PermissionRoleFormData>(getPermissionRoleFormData(item));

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
