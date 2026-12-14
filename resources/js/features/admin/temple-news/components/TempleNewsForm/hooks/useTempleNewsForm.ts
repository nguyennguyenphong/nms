import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleNewsFormData,
    TempleNewsFormProps,
} from '@/features/admin/temple-news/components/TempleNewsForm/types';
import {
    getTempleNewsFormData,
    serializeTempleNewsFormData,
} from '@/features/admin/temple-news/components/TempleNewsForm/utils/getTempleNewsFormData';

interface UseTempleNewsFormOptions {
    item: TempleNewsFormProps['item'];
    actionUrl: TempleNewsFormProps['actionUrl'];
}

export default function useTempleNewsForm({
    item,
    actionUrl,
}: UseTempleNewsFormOptions) {
    const form = useForm<TempleNewsFormData>(getTempleNewsFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeTempleNewsFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as TempleNewsFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getTempleNewsFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return { form, submit };
}
