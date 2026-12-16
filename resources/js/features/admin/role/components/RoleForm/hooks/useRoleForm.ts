import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { RoleFormData } from '@/features/admin/role/components/RoleForm/types';
import { getRoleFormData } from '@/features/admin/role/components/RoleForm/utils/getRoleFormData';
import type { RoleItem } from '@/features/admin/role/types';

interface UseRoleFormOptions {
    item?: RoleItem | null;
    actionUrl: string;
}

export function useRoleForm({ item, actionUrl }: UseRoleFormOptions) {
    const isUpdate = Boolean(item);
    const form = useForm<RoleFormData>(getRoleFormData(item));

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
