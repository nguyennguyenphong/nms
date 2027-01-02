import { useEffect, useRef } from 'react';

import type {
    BuddhistFormData,
    BuddhistFormProps,
} from '@/features/admin/buddhist/components/BuddhistForm/types';
import {
    getBuddhistFormData,
    serializeBuddhistFormData,
} from '@/features/admin/buddhist/components/BuddhistForm/utils/getBuddhistFormData';
import { buddhistSchema } from '@/features/admin/buddhist/schemas/buddhistSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseBuddhistFormOptions {
    item: BuddhistFormProps['item'];
    actionUrl: BuddhistFormProps['actionUrl'];
}

export default function useBuddhistForm({
    item,
    actionUrl,
}: UseBuddhistFormOptions) {
    const form = useValidatedInertiaForm<BuddhistFormData>({
        initialValues: getBuddhistFormData(item),
        schema: buddhistSchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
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

    const submit = submitWithValidation({
        actionUrl,
        method: 'post',
        visitOptions: { preserveScroll: true },
    });

    return { form, submit };
}
