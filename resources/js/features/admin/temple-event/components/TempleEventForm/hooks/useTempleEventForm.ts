import { useEffect, useRef } from 'react';
import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { TempleEventFormData, TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';
import { getTempleEventFormData } from '@/features/admin/temple-event/components/TempleEventForm/utils/getTempleEventFormData';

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
    const form = useForm<TempleEventFormData>(
        getTempleEventFormData(item, defaultContact),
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

        const latestData = getTempleEventFormData(currentItem);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();

        if (item) {
            form.transform((data) => ({
                ...data,
                _method: 'put',
            }));
            form.post(actionUrl, { preserveScroll: true, forceFormData: true });
            return;
        }

        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return {
        form,
        submit,
    };
}
