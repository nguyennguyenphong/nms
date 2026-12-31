import type { RoleMenuPermissionFormValues } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/types';
import { getRoleMenuPermissionFormData } from '@/features/admin/role-menu-permissions/components/RoleMenuPermissionForm/utils/getRoleMenuPermissionFormData';
import { roleMenuPermissionFormSchema } from '@/features/admin/role-menu-permissions/schemas/roleMenuPermissionsSchema';
import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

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
    const form = useValidatedInertiaForm<RoleMenuPermissionFormValues>({
        initialValues: getRoleMenuPermissionFormData(item),
        schema: roleMenuPermissionFormSchema,
    });

    const handleSubmit = form.submitWithValidation({
        actionUrl,
        method,
    });

    return {
        ...form,
        handleSubmit,
    };
}
