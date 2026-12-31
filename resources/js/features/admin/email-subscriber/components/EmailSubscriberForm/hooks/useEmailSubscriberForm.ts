import { useEffect, useRef } from 'react';

import type {
    EmailSubscriberFormData,
    EmailSubscriberFormProps,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import {
    getEmailSubscriberFormData,
    serializeEmailSubscriberFormData,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/utils/getEmailSubscriberFormData';
import { emailSubscriberSchema } from '@/features/admin/email-subscriber/schemas/emailSubscriberSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseEmailSubscriberFormOptions {
    item: EmailSubscriberFormProps['item'];
    actionUrl: EmailSubscriberFormProps['actionUrl'];
}

export default function useEmailSubscriberForm({
    item,
    actionUrl,
}: UseEmailSubscriberFormOptions) {
    const form = useValidatedInertiaForm<EmailSubscriberFormData>({
        initialValues: getEmailSubscriberFormData(item),
        schema: emailSubscriberSchema,
    });
    const { setData, setDefaults, transform, submitWithValidation } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeEmailSubscriberFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as EmailSubscriberFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getEmailSubscriberFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.updated_at, setData, setDefaults]);

    const submit = submitWithValidation({
        actionUrl,
        method: 'post',
        visitOptions: { preserveScroll: true },
    });

    return { form, submit };
}
