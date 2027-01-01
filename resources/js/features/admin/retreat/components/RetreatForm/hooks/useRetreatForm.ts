import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import { getRetreatFormData } from '@/features/admin/retreat/components/RetreatForm/utils/getRetreatFormData';
import { retreatSchema } from '@/features/admin/retreat/schemas/retreatSchema';
import type {
    RetreatFormData,
    RetreatFormProps,
} from '@/features/admin/retreat/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseRetreatFormOptions {
    item: RetreatFormProps['item'];
    actionUrl: RetreatFormProps['actionUrl'];
}

export default function useRetreatForm({
    item,
    actionUrl,
}: UseRetreatFormOptions) {
    const form = useValidatedInertiaForm<RetreatFormData>({
        initialValues: getRetreatFormData(item),
        schema: retreatSchema,
    });
    const { setData, setDefaults } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        const currentItem = itemRef.current;

        if (!currentItem) {
            return;
        }

        const latestData = getRetreatFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.id, item?.version, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        if (form.processing || !form.validate()) {
            return;
        }

        if (item) {
            form.put(actionUrl, {
                preserveScroll: true,
            });
            return;
        }

        form.post(actionUrl, {
            preserveScroll: true,
        });
    }

    return {
        form,
        submit,
    };
}
