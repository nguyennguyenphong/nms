import { router, useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';

import type { TempleWebAnnouncementFormData } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/types';
import { getTempleWebAnnouncementFormData } from '@/features/admin/temple-web-announcements/components/TempleWebAnnouncementForm/utils/getTempleWebAnnouncementFormData';
import type { TempleWebAnnouncementItem } from '@/features/admin/temple-web-announcements/types';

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

    const { data, setData, post, put, processing, errors } =
        useForm<TempleWebAnnouncementFormData>(
            getTempleWebAnnouncementFormData(item),
        );

    const handleSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (method === 'put') {
            put(actionUrl);
            return;
        }
        post(actionUrl);
    };

    const handleDispatchNow = () => {
        if (!dispatchUrl) {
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
        data,
        setData,
        processing,
        errors,
        dispatching,
        handleSubmit,
        handleDispatchNow,
    };
}
