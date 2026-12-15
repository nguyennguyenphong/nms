import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    EmailSubscriberFormData,
    EmailSubscriberFormProps,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import {
    getEmailSubscriberFormData,
    serializeEmailSubscriberFormData,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/utils/getEmailSubscriberFormData';

interface UseEmailSubscriberFormOptions {
    item: EmailSubscriberFormProps['item'];
    actionUrl: EmailSubscriberFormProps['actionUrl'];
}

export default function useEmailSubscriberForm({
    item,
    actionUrl,
}: UseEmailSubscriberFormOptions) {
    const form = useForm<EmailSubscriberFormData>(getEmailSubscriberFormData(item));
    const { setData, setDefaults, transform } = form;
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

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, { preserveScroll: true });
    }

    return { form, submit };
}
