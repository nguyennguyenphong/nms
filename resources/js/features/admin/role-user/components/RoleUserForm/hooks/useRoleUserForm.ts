import type { RoleUserFormData } from '@/features/admin/role-user/components/RoleUserForm/types';
import { getRoleUserFormData } from '@/features/admin/role-user/components/RoleUserForm/utils/getRoleUserFormData';
import { roleUserFormSchema } from '@/features/admin/role-user/schemas/roleUserSchema';
import type { RoleUserItem } from '@/features/admin/role-user/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseRoleUserFormOptions {
    item?: RoleUserItem | null;
    actionUrl: string;
}

export function useRoleUserForm({ item, actionUrl }: UseRoleUserFormOptions) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<RoleUserFormData>({
        initialValues: getRoleUserFormData(item),
        schema: roleUserFormSchema,
    });

    const submit = form.submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
    });

    return { form, submit, isUpdate };
}
