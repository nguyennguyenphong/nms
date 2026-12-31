import { useEffect, useMemo, useRef } from 'react';

import type {
    UserFormData,
    UserFormProps,
} from '@/features/admin/user/components/UserForm/types';
import {
    getUserFormData,
    serializeUserFormData,
} from '@/features/admin/user/components/UserForm/utils/getUserFormData';
import { createUserFormSchema } from '@/features/admin/user/schemas/userSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

interface UseUserFormOptions {
    item: UserFormProps['item'];
    actionUrl: UserFormProps['actionUrl'];
}

export default function useUserForm({ item, actionUrl }: UseUserFormOptions) {
    const isUpdate = Boolean(item);
    const schema = useMemo(
        () => createUserFormSchema(isUpdate),
        [isUpdate],
    );
    const form = useValidatedInertiaForm<UserFormData>({
        initialValues: getUserFormData(item),
        schema,
    });
    const { setData, setDefaults, transform, clearClientErrors } = form;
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
        clearClientErrors();
    }, [clearClientErrors, item?.updated_at, setData, setDefaults]);

    const submit = form.submitWithValidation({
        actionUrl,
        method: 'post',
        visitOptions: {
            forceFormData: true,
        },
    });

    return { form, submit };
}
