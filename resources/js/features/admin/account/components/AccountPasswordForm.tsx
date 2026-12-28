import type { InertiaFormProps } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useTranslation } from '@/shared/i18n';
import { AppGrid, SectionCard } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { Icon } from '@/shared/ui/icons/Icon';

interface PasswordFormData {
    current_password: string;
    password: string;
    password_confirmation: string;
}

interface AccountPasswordFormProps {
    form: InertiaFormProps<PasswordFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

export default function AccountPasswordForm({
    form,
    onSubmit,
}: AccountPasswordFormProps) {
    const { t } = useTranslation();

    return (
        <form onSubmit={onSubmit}>
            <SectionCard
                title={t('cards.accountPasswordTitle')}
                description={t('cards.accountPasswordDescription')}
            >
                <Stack gap="md">
                    <AppGrid>
                        <AppGrid.Col span={12}>
                            <PasswordField
                                required
                                label={t('accountSecurity.currentPassword')}
                                placeholder={t(
                                    'accountSecurity.currentPasswordPlaceholder',
                                )}
                                value={form.data.current_password}
                                error={form.errors.current_password}
                                onChange={(e) =>
                                    form.setData(
                                        'current_password',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <PasswordField
                                required
                                minLength={8}
                                maxLength={20}
                                label={t('accountSecurity.newPassword')}
                                placeholder={t(
                                    'accountSecurity.newPasswordPlaceholder',
                                )}
                                value={form.data.password}
                                error={form.errors.password}
                                onChange={(e) =>
                                    form.setData(
                                        'password',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <PasswordField
                                required
                                minLength={8}
                                maxLength={20}
                                label={t('accountSecurity.confirmPassword')}
                                placeholder={t(
                                    'accountSecurity.confirmPasswordPlaceholder',
                                )}
                                value={form.data.password_confirmation}
                                error={form.errors.password_confirmation}
                                onChange={(e) =>
                                    form.setData(
                                        'password_confirmation',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>
                    <Group justify="flex-end">
                        <AppButton
                            type="submit"
                            loading={form.processing}
                            leftSection={<Icon name="lockCheck" size={16} />}
                        >
                            {t('accountSecurity.updatePassword')}
                        </AppButton>
                    </Group>
                </Stack>
            </SectionCard>
        </form>
    );
}
