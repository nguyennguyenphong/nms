import { useEffect, useRef, type SyntheticEvent } from 'react';

import type {
    TempleEventFormData,
    TempleEventFormProps,
} from '@/features/admin/temple-event/components/TempleEventForm/types';
import { getTempleEventFormData } from '@/features/admin/temple-event/components/TempleEventForm/utils/getTempleEventFormData';
import { templeEventSchema } from '@/features/admin/temple-event/schemas/templeEventSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleEventFormOptions {
    item: TempleEventFormProps['item'];
    defaultContact?: TempleEventFormProps['defaultContact'];
    actionUrl: TempleEventFormProps['actionUrl'];
}

export default function useTempleEventForm({
    item,
    defaultContact,
    actionUrl,
}: UseTempleEventFormOptions) {
    const form = useValidatedInertiaForm<TempleEventFormData>({
        initialValues: getTempleEventFormData(item, defaultContact),
        schema: templeEventSchema,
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

        const latestData = getTempleEventFormData(currentItem);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        if (form.processing || !form.validate()) {
            return;
        }

        if (item) {
            form.transform((data) => ({
                ...data,
                _method: 'put',
            }));
        }

        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return {
        form,
        submit,
    };
}
