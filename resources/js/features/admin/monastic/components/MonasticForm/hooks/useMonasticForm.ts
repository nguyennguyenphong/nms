import { useEffect, useRef } from 'react';

import type {
    MonasticFormData,
    MonasticFormProps,
} from '@/features/admin/monastic/components/MonasticForm/types';
import {
    getMonasticFormData,
    serializeMonasticFormData,
} from '@/features/admin/monastic/components/MonasticForm/utils/getMonasticFormData';
import { monasticSchema } from '@/features/admin/monastic/schemas/monasticSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseMonasticFormOptions {
    item: MonasticFormProps['item'];
    actionUrl: MonasticFormProps['actionUrl'];
}

export default function useMonasticForm({
    item,
    actionUrl,
}: UseMonasticFormOptions) {
    const form = useValidatedInertiaForm<MonasticFormData>({
        initialValues: getMonasticFormData(item),
        schema: monasticSchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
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

    const submit = submitWithValidation({
        actionUrl,
        method: 'post',
        visitOptions: { preserveScroll: true, forceFormData: true },
    });

    return { form, submit };
}
