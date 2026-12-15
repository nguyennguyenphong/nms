import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    MonasticFormData,
    MonasticFormProps,
} from '@/features/admin/monastic/components/MonasticForm/types';
import {
    getMonasticFormData,
    serializeMonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/utils/getMonasticFormData';

interface UseMonasticFormOptions {
    item: MonasticFormProps['item'];
    actionUrl: MonasticFormProps['actionUrl'];
}

export default function useMonasticForm({
    item,
    actionUrl,
}: UseMonasticFormOptions) {
    const form = useForm<MonasticFormData>(getMonasticFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeMonasticFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as MonasticFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getMonasticFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, item?.avatar, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return { form, submit };
}
