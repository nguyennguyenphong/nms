import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    BuddhistFormData,
    BuddhistFormProps,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import {
    getBuddhistFormData,
    serializeBuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/utils/getBuddhistFormData';

interface UseBuddhistFormOptions {
    item: BuddhistFormProps['item'];
    actionUrl: BuddhistFormProps['actionUrl'];
}

export default function useBuddhistForm({
    item,
    actionUrl,
}: UseBuddhistFormOptions) {
    const form = useForm<BuddhistFormData>(getBuddhistFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeBuddhistFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as BuddhistFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getBuddhistFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.updated_at, item?.url_qualification, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true });
    }

    return { form, submit };
}
