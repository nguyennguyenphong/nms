import type { RoleFormData } from '@/features/admin/role/components/RoleForm/types';
import { getRoleFormData } from '@/features/admin/role/components/RoleForm/utils/getRoleFormData';
import { roleFormSchema } from '@/features/admin/role/schemas/roleSchema';
import type { RoleItem } from '@/features/admin/role/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseRoleFormOptions {
    item?: RoleItem | null;
    actionUrl: string;
}

export function useRoleForm({ item, actionUrl }: UseRoleFormOptions) {
    const isUpdate = Boolean(item);
    const form = useValidatedInertiaForm<RoleFormData>({
        initialValues: getRoleFormData(item),
        schema: roleFormSchema,
    });

    const submit = form.submitWithValidation({
        actionUrl,
        method: isUpdate ? 'put' : 'post',
    });

    return { form, submit, isUpdate };
}
