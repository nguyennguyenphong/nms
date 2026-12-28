import { useForm } from '@inertiajs/react';
import type { SyntheticEvent } from 'react';
import { useCallback, useEffect } from 'react';

import { getAccountSettingsFormData } from '@/features/admin/account/components/AccountSettingsForm/utils/getAccountSettingsFormData';
import type {
    AccountSettingsData,
    AccountSettingsFormData,
    AccountSettingsUrls,
} from '@/features/admin/account/types';

export function useAccountSettings(
    account: AccountSettingsData,
    urls: AccountSettingsUrls,
) {
    const form = useForm<AccountSettingsFormData>(
        getAccountSettingsFormData(account),
    );

    useEffect(() => {
        form.setData(getAccountSettingsFormData(account));
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [account.username, account.email, account.phone, account.user_avatar]);

    const handleSubmit = useCallback(
        (event: SyntheticEvent) => {
            event.preventDefault();

            form.transform((data) => ({
                _method: data._method,
                username: data.username,
                email: data.email,
                phone: data.phone,
                remove_avatar: data.remove_avatar,
                ...(data.user_avatar instanceof File
                    ? { user_avatar: data.user_avatar }
                    : {}),
            }));

            form.post(urls.update, {
                forceFormData: true,
                preserveScroll: true,
                onSuccess: () => {
                    form.setData('remove_avatar', false);
                },
            });
        },
        [form, urls.update],
    );

    return {
        form,
        handleSubmit,
    };
}
