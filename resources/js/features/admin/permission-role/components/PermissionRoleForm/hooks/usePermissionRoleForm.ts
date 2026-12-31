import type { PermissionRoleFormData } from '@/features/admin/permission-role/components/PermissionRoleForm/types';
import { getPermissionRoleFormData } from '@/features/admin/permission-role/components/PermissionRoleForm/utils/getPermissionRoleFormData';
import { permissionRoleFormSchema } from '@/features/admin/permission-role/schemas/permissionRoleSchema';
import type { PermissionRoleItem } from '@/features/admin/permission-role/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UsePermissionRoleFormOptions {
    item?: PermissionRoleItem | null;
    actionUrl: string;
}

export function usePermissionRoleForm({
    item,
    actionUrl,
}: UsePermissionRoleFormOptions) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<PermissionRoleFormData>({
        initialValues: getPermissionRoleFormData(item),
        schema: permissionRoleFormSchema,
    });

    const submit = form.submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
    });

    return { form, submit, isUpdate };
}
