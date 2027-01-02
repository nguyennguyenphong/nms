import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleNotificationTemplateFormData,
    TempleNotificationTemplateFormProps,
} from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/types';
import { getTempleNotificationTemplateFormData } from '@/features/admin/temple-notification-template/components/TempleNotificationTemplateForm/utils/getTempleNotificationTemplateFormData';
import { templeNotificationTemplateSchema } from '@/features/admin/temple-notification-template/schemas/templeNotificationTemplateSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleNotificationTemplateFormOptions {
    item: TempleNotificationTemplateFormProps['item'];
    actionUrl: string;
}

export default function useTempleNotificationTemplateForm({
    item,
    actionUrl,
}: UseTempleNotificationTemplateFormOptions) {
    const form = useValidatedInertiaForm<TempleNotificationTemplateFormData>({
        initialValues: getTempleNotificationTemplateFormData(item),
        schema: templeNotificationTemplateSchema,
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

        const latestData = getTempleNotificationTemplateFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.updated_at, setData, setDefaults]);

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
