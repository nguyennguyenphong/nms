import type { TempleMenuFormValues } from '@/features/admin/temple-menus/components/TempleMenuForm/types';
import { getTempleMenuFormData } from '@/features/admin/temple-menus/components/TempleMenuForm/utils/getTempleMenuFormData';
import { templeMenuSchema } from '@/features/admin/temple-menus/schemas/templeMenuSchema';
import type { TempleMenuItem } from '@/features/admin/temple-menus/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleMenuFormOptions {
    item?: TempleMenuItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleMenuForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleMenuFormOptions) {
    const form = useValidatedInertiaForm<TempleMenuFormValues>({
        initialValues: getTempleMenuFormData(item),
        schema: templeMenuSchema,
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
