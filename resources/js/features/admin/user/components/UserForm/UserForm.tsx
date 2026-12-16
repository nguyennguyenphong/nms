import { router } from '@inertiajs/react';
import { Group, Modal, Stack, Text } from '@mantine/core';
import { useState } from 'react';

import {
    UserInformationSection,
    UserSecuritySection,
} from '@/features/admin/user/components/UserForm/components';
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

    const handleConfirmResetPassword = () => {
        if (!resetPasswordUrl || resettingPassword) {
            return;
        }
        router.post(
            resetPasswordUrl,
            {},
            {
                preserveScroll: true,
                onStart: () => setResettingPassword(true),
                onFinish: () => {
                    setResettingPassword(false);
                    setResetModalOpen(false);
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
                    onChange={form.setData}
                />

                <UserSecuritySection
                    item={item}
                    value={form.data}
                    errors={form.errors}
                    lockUrl={lockUrl}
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
                <Modal
                    opened={resetModalOpen}
                    onClose={resettingPassword ? () => {} : () => setResetModalOpen(false)}
                    title={t('user.resetPasswordTitle')}
                    centered
                >
                    <Stack gap="md">
                        <Text size="sm">
                            {t('user.resetPasswordConfirm', {
                                name: item.username,
                                email: item.email,
                            })}
                        </Text>

                        <Group justify="flex-end">
                            <AppButton
                                variant="default"
                                disabled={resettingPassword}
                                onClick={() => setResetModalOpen(false)}
                            >
                                {t('actions.cancel')}
                            </AppButton>
                            <AppButton
                                color="orange"
                                leftSection={<Icon name="mail" size={16} />}
                                loading={resettingPassword}
                                onClick={handleConfirmResetPassword}
                            >
                                {t('user.resetPasswordConfirmButton')}
                            </AppButton>
                        </Group>
                    </Stack>
                </Modal>
            )}
        </form>
    );
}
