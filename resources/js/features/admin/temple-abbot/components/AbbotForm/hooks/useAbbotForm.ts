import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    AbbotFormData,
    AbbotFormProps,
} from '@/features/admin/temple-abbot/components/AbbotForm/types';
import {
    getAbbotFormData,
    serializeAbbotFormData,
} from '@/features/admin/temple-abbot/components/AbbotForm/utils/getAbbotFormData';
import { templeAbbotSchema } from '@/features/admin/temple-abbot/schemas/templeAbbotSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseAbbotFormOptions {
    item: AbbotFormProps['item'];
    actionUrl: AbbotFormProps['actionUrl'];
}

export default function useAbbotForm({ item, actionUrl }: UseAbbotFormOptions) {
    const form = useValidatedInertiaForm<AbbotFormData>({
        initialValues: getAbbotFormData(item),
        schema: templeAbbotSchema,
    });
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeAbbotFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as AbbotFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getAbbotFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, item?.avatar_abbot, item?.avatar, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        if (form.processing || !form.validate()) {
            return;
        }
        form.post(actionUrl, { preserveScroll: true, forceFormData: true });
    }

    return { form, submit };
}
