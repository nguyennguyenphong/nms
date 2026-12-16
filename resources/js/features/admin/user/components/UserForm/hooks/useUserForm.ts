import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useEffect, useRef } from 'react';

import type {
    UserFormData,
    UserFormProps,
} from '@/features/admin/user/components/UserForm/types';
import {
    getUserFormData,
    serializeUserFormData,
} from '@/features/admin/user/components/UserForm/utils/getUserFormData';

interface UseUserFormOptions {
    item: UserFormProps['item'];
    actionUrl: UserFormProps['actionUrl'];
}

export default function useUserForm({ item, actionUrl }: UseUserFormOptions) {
    const form = useForm<UserFormData>(getUserFormData(item));
    const { setData, setDefaults, transform } = form;
    const itemRef = useRef(item);

    useEffect(() => {
        itemRef.current = item;
    }, [item]);

    useEffect(() => {
        transform(
            (data) =>
                serializeUserFormData(
                    data,
                    Boolean(itemRef.current),
                ) as unknown as UserFormData,
        );
    }, [transform]);

    useEffect(() => {
        const currentItem = itemRef.current;
        if (!currentItem) {
            return;
        }

        const latestData = getUserFormData(currentItem);
        setData(latestData);
        setDefaults(latestData);
    }, [item?.updated_at, setData, setDefaults]);

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(actionUrl, {
            preserveScroll: true,
            forceFormData: true,
        });
    }

    return { form, submit };
}
