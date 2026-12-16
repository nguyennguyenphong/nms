import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { RoleUserFormData } from '@/features/admin/role-user/components/RoleUserForm/types';
import { getRoleUserFormData } from '@/features/admin/role-user/components/RoleUserForm/utils/getRoleUserFormData';
import type { RoleUserItem } from '@/features/admin/role-user/types';

interface UseRoleUserFormOptions {
    item?: RoleUserItem | null;
    actionUrl: string;
}

export function useRoleUserForm({ item, actionUrl }: UseRoleUserFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<RoleUserFormData>(getRoleUserFormData(item));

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
