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
import { templeInfoSchema } from '@/features/admin/temple-info/schemas/templeInfoSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseTempleInfoFormOptions {
    item: TempleInfoFormProps['item'];
    actionUrl: TempleInfoFormProps['actionUrl'];
}

export default function useTempleInfoForm({
    item,
    actionUrl,
}: UseTempleInfoFormOptions) {
    const form = useValidatedInertiaForm<TempleInfoFormData>({
        initialValues: getTempleInfoFormData(item),
        schema: templeInfoSchema,
    });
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
        if (form.processing || !form.validate()) {
            return;
        }
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return { form, submit };
}
