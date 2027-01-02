import type { ZodType } from 'zod';
import { useEffect, useRef } from 'react';

import { baseCategoryFormSchema } from '@/shared/forms/commonSchemas';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import type { FormDataType } from '@inertiajs/core';

export function useCategoryForm<
    TItem extends { version: number },
    TFormData extends FormDataType<TFormData>,
>(
    item: TItem | undefined,
    getInitialData: (item?: TItem) => TFormData,
    serializeData: (data: TFormData) => Record<string, unknown>,
    schema: ZodType<unknown> = baseCategoryFormSchema,
) {
    const form = useValidatedInertiaForm<TFormData>({
        initialValues: getInitialData(item),
        schema,
    });
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);
    const getInitialDataRef = useRef(getInitialData);
    const serializeDataRef = useRef(serializeData);

    useEffect(() => {
        itemRef.current = item;
        getInitialDataRef.current = getInitialData;
        serializeDataRef.current = serializeData;
    }, [item, getInitialData, serializeData]);

    useEffect(() => {
        transform(
            (data) => serializeDataRef.current(data) as unknown as TFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;

        if (!currentItem) {
            return;
        }

        const latestData = getInitialDataRef.current(currentItem);

        setData(latestData);
        setDefaults(latestData);
    }, [item?.version, setData, setDefaults]);

    return form;
}
