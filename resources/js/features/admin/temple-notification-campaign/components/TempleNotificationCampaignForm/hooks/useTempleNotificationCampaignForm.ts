import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleNotificationCampaignFormData,
    TempleNotificationCampaignFormProps,
} from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/types';
import { getTempleNotificationCampaignFormData } from '@/features/admin/temple-notification-campaign/components/TempleNotificationCampaignForm/utils/getTempleNotificationCampaignFormData';
import { templeNotificationCampaignSchema } from '@/features/admin/temple-notification-campaign/schemas/templeNotificationCampaignSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleNotificationCampaignFormOptions {
    item: TempleNotificationCampaignFormProps['item'];
    actionUrl: string;
}

export default function useTempleNotificationCampaignForm({
    item,
    actionUrl,
}: UseTempleNotificationCampaignFormOptions) {
    const form = useValidatedInertiaForm<TempleNotificationCampaignFormData>({
        initialValues: getTempleNotificationCampaignFormData(item),
        schema: templeNotificationCampaignSchema,
    });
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
        if (form.processing || !form.validate()) {
            return;
        }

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
