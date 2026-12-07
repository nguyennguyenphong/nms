import { useEffect, useRef } from 'react';
import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';

import type { TempleEventFormData, TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';
import { getTempleEventFormData } from '@/features/admin/temple-event/components/TempleEventForm/utils/getTempleEventFormData';

interface UseTempleEventFormOptions {
    item: TempleEventFormProps['item'];
    actionUrl: TempleEventFormProps['actionUrl'];
}

export default function useTempleEventForm({
    item,
    actionUrl,
}: UseTempleEventFormOptions) {
    const form = useForm<TempleEventFormData>(
        getTempleEventFormData(item),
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
            form.put(actionUrl);
            return;
        }

        form.post(actionUrl);
    }

    return {
        form,
        submit,
    };
}
