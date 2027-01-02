import type { TempleTagFormValues } from '@/features/admin/temple-tags/components/TempleTagForm/types';
import { getTempleTagFormData } from '@/features/admin/temple-tags/components/TempleTagForm/utils/getTempleTagFormData';
import { templeTagSchema } from '@/features/admin/temple-tags/schemas/templeTagSchema';
import type { TempleTagItem } from '@/features/admin/temple-tags/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleTagFormOptions {
    item?: TempleTagItem;
    actionUrl: string;
    method?: 'post' | 'put';
}

export function useTempleTagForm({
    item,
    actionUrl,
    method = 'post',
}: UseTempleTagFormOptions) {
    const form = useValidatedInertiaForm<TempleTagFormValues>({
        initialValues: getTempleTagFormData(item),
        schema: templeTagSchema,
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
