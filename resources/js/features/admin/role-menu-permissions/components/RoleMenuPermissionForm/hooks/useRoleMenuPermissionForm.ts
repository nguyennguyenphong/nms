import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import { getRoleMenuPermissionFormData } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/utils/getRoleMenuPermissionFormData';
import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';

interface UseRoleMenuPermissionFormOptions {
    item?: RoleMenuPermissionItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useRoleMenuPermissionForm({
    item,
    actionUrl,
    method = 'post',
}: UseRoleMenuPermissionFormOptions) {
    const form = useForm<RoleMenuPermissionFormValues>(
        getRoleMenuPermissionFormData(item),
    );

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
