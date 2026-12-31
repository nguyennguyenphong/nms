import type { SyntheticEvent } from 'react';
import { useCallback, useEffect } from 'react';

import { getAccountSettingsFormData } from '@/features/admin/account/components/AccountSettingsForm/utils/getAccountSettingsFormData';
import { accountSettingsFormSchema } from '@/features/admin/account/schemas/accountSchema';
import type {
    AccountSettingsData,
    AccountSettingsFormData,
    AccountSettingsUrls,
} from '@/features/admin/account/types';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';

export function useAccountSettings(
    account: AccountSettingsData,
    urls: AccountSettingsUrls,
) {
    const form = useValidatedInertiaForm<AccountSettingsFormData>({
        initialValues: getAccountSettingsFormData(account),
        schema: accountSettingsFormSchema,
    });

    useEffect(() => {
        form.setData(getAccountSettingsFormData(account));
        form.clearClientErrors();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [account.username, account.email, account.phone, account.user_avatar]);

    const handleSubmit = useCallback(
        (event: SyntheticEvent) => {
            event.preventDefault();

            if (form.processing) {
                return;
            }

            if (!form.validate()) {
                return;
            }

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
                    form.setField('remove_avatar', false);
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
