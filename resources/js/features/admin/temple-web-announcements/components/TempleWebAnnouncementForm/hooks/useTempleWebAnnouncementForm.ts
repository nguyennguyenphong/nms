import { router } from '@inertiajs/react';
import { useState } from 'react';

import type { TempleWebAnnouncementFormData } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import { getTempleWebAnnouncementFormData } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/utils/getTempleWebAnnouncementFormData';
import { templeWebAnnouncementSchema } from '@/features/admin/temple-web-announcements/schemas/templeWebAnnouncementSchema';
import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleWebAnnouncementFormOptions {
    item?: TempleWebAnnouncementItem;
    actionUrl: string;
    dispatchUrl?: string | null;
    method?: 'post' | 'put';
}

export function useTempleWebAnnouncementForm({
    item,
    actionUrl,
    dispatchUrl,
    method = 'post',
}: UseTempleWebAnnouncementFormOptions) {
    const [dispatching, setDispatching] = useState(false);

    const form = useValidatedInertiaForm<TempleWebAnnouncementFormData>({
        initialValues: getTempleWebAnnouncementFormData(item),
        schema: templeWebAnnouncementSchema,
    });

    const handleSubmit = form.submitWithValidation({
        actionUrl,
        method,
    });

    const handleDispatchNow = () => {
        if (!dispatchUrl || dispatching) {
            return;
        }
        setDispatching(true);
        router.post(
            dispatchUrl,
            {},
            {
                onFinish: () => setDispatching(false),
            },
        );
    };

    return {
        data: form.data,
        setData: form.setData,
        processing: form.processing,
        errors: form.errors,
        dispatching,
        handleSubmit,
        handleDispatchNow,
    };
}
