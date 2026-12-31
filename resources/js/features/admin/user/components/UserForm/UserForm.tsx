import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import {
    UserInformationSection,
    UserSecuritySection,
} from '@/features/admin/user/components/UserForm/components';
import ResetPasswordModal from '@/features/admin/user/components/UserForm/components/ResetPasswordModal';
import { useUserForm } from '@/features/admin/user/components/UserForm/hooks';
import type { UserFormProps } from '@/features/admin/user/components/UserForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

export default function UserForm({
    item,
    actionUrl,
    cancelUrl,
    lockUrl,
    resetPasswordUrl,
    deleteConfirmationUrl,
}: UserFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useUserForm({ item, actionUrl });
    const [resetModalOpen, setResetModalOpen] = useState(false);
    const [resettingPassword, setResettingPassword] = useState(false);

    const handleConfirmResetPassword = (password: string) => {
        if (!resetPasswordUrl || resettingPassword) {
            return;
        }
        router.post(
            resetPasswordUrl,
            { password },
            {
                preserveScroll: true,
                onStart: () => setResettingPassword(true),
                onSuccess: () => setResetModalOpen(false),
                onFinish: () => {
                    setResettingPassword(false);
                },
            },
        );
    };

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <UserInformationSection
                    value={form.data}
                    errors={form.errors}
                    isUpdate={Boolean(item)}
                    onChange={form.setField}
                />

                <UserSecuritySection
                    item={item}
                    value={form.data}
                    errors={form.errors}
                    lockUrl={lockUrl}
                    onChange={form.setField}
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
                    extraRightActions={
                        item && resetPasswordUrl ? (
                            <AppButton
                                type="button"
                                variant="light"
                                color="orange"
                                leftSection={<Icon name="refresh" size={16} />}
                                loading={resettingPassword}
                                onClick={() => setResetModalOpen(true)}
                            >
                                {t('user.resetPassword')}
                            </AppButton>
                        ) : undefined
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>

            {item && resetPasswordUrl && (
                <ResetPasswordModal
                    key={resetModalOpen ? 'open' : 'closed'}
                    opened={resetModalOpen}
                    loading={resettingPassword}
                    username={item.username}
                    email={item.email}
                    onClose={() => setResetModalOpen(false)}
                    onConfirm={handleConfirmResetPassword}
                />
            )}
        </form>
    );
}
