import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import {
    UserInformationSection,
    UserSecuritySection,
} from '@/features/admin/user/components/UserForm/components';
import { useUserForm } from '@/features/admin/user/components/UserForm/hooks';
import type { UserFormProps } from '@/features/admin/user/components/UserForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function UserForm({
    item,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
}: UserFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useUserForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <UserInformationSection
                    value={form.data}
                    errors={form.errors}
                    isUpdate={Boolean(item)}
                    onChange={form.setData}
                />

                <UserSecuritySection
                    item={item}
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
