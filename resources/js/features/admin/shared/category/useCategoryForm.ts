import { useForm } from '@inertiajs/react';
import { useEffect, useRef } from 'react';

export function useCategoryForm<
    TItem extends { version: number },
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    TFormData extends Record<string, any>,
>(
    item: TItem | undefined,
    getInitialData: (item?: TItem) => TFormData,
    serializeData: (data: TFormData) => Record<string, unknown>,
) {
    const form = useForm<TFormData>(getInitialData(item));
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
        transform((data) => serializeDataRef.current(data) as unknown as TFormData);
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
