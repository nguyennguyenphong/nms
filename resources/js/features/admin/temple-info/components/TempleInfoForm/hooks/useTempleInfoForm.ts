import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    TempleInfoFormData,
    TempleInfoFormProps,
} from '@/features/admin/temple-info/components/TempleInfoForm/types';
import {
    getTempleInfoFormData,
    serializeTempleInfoFormData,
} from '@/features/admin/temple-info/components/TempleInfoForm/utils/getTempleInfoFormData';

interface UseTempleInfoFormOptions {
    item: TempleInfoFormProps['item'];
    actionUrl: TempleInfoFormProps['actionUrl'];
}

export default function useTempleInfoForm({
    item,
    actionUrl,
}: UseTempleInfoFormOptions) {
    const form = useForm<TempleInfoFormData>(getTempleInfoFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeTempleInfoFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as TempleInfoFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getTempleInfoFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, item?.logo, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return { form, submit };
}
