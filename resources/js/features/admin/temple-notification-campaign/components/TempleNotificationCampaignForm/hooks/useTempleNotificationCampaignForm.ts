import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleNotificationCampaignFormData,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { getTempleNotificationCampaignFormData } from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/utils/getTempleNotificationCampaignFormData';

interface UseTempleNotificationCampaignFormOptions {
    item: TempleNotificationCampaignFormProps['item'];
    actionUrl: string;
}

export default function useTempleNotificationCampaignForm({
    item,
    actionUrl,
}: UseTempleNotificationCampaignFormOptions) {
    const form = useForm<TempleNotificationCampaignFormData>(
        getTempleNotificationCampaignFormData(item),
    );
    const { setData, setDefaults } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getTempleNotificationCampaignFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.put(actionUrl, { preserveScroll: true });
            return;
        }

        form.post(actionUrl, { preserveScroll: true });
    }

    return {
        form,
        submit,
    };
}
