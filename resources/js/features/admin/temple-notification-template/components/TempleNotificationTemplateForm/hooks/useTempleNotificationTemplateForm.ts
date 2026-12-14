import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleNotificationTemplateFormData,
    TempleNotificationTemplateFormProps,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { getTempleNotificationTemplateFormData } from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/utils/getTempleNotificationTemplateFormData';

interface UseTempleNotificationTemplateFormOptions {
    item: TempleNotificationTemplateFormProps['item'];
    actionUrl: string;
}

export default function useTempleNotificationTemplateForm({
    item,
    actionUrl,
}: UseTempleNotificationTemplateFormOptions) {
    const form = useForm<TempleNotificationTemplateFormData>(
        getTempleNotificationTemplateFormData(item),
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

        const latestData = getTempleNotificationTemplateFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.updated_at, setData, setDefaults]);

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
