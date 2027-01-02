import type { PermissionFormData } from '@/features/admin/permission/components/PermissionForm/types';
import { getPermissionFormData } from '@/features/admin/permission/components/PermissionForm/utils/getPermissionFormData';
import { permissionFormSchema } from '@/features/admin/permission/schemas/permissionSchema';
import type { PermissionItem } from '@/features/admin/permission/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UsePermissionFormOptions {
    item?: PermissionItem | null;
    actionUrl: string;
}

export function usePermissionForm({
    item,
    actionUrl,
}: UsePermissionFormOptions) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<PermissionFormData>({
        initialValues: getPermissionFormData(item),
        schema: permissionFormSchema,
    });

    const submit = form.submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
    });

    return { form, submit, isUpdate };
}
