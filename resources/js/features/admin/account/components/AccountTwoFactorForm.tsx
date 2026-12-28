import type { InertiaFormProps } from '@inertiajs/react';
import { Badge, Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import { useTranslation } from '@/shared/i18n';
import { SectionCard, SwitchField } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { Icon } from '@/shared/ui/icons/Icon';

interface TwoFactorFormData {
    two_factor_enabled: boolean;
    current_password: string;
}

interface AccountTwoFactorFormProps {
    twoFactorEnabled: boolean;
    form: InertiaFormProps<TwoFactorFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

export default function AccountTwoFactorForm({
    twoFactorEnabled,
    form,
    onSubmit,
}: AccountTwoFactorFormProps) {
    const { t } = useTranslation();

    return (
        <form onSubmit={onSubmit}>
            <SectionCard
                title={t('cards.accountTwoFactorTitle')}
                description={t('cards.accountTwoFactorDescription')}
            >
                <Stack gap="md">
                    <Group justify="space-between">
                        <SwitchField
                            label={t('accountSecurity.twoFactorToggleLabel')}
                            description={t(
                                'accountSecurity.twoFactorDescription',
                            )}
                            checked={form.data.two_factor_enabled}
                            error={form.errors.two_factor_enabled}
                            onChange={(e) =>
                                form.setData(
                                    'two_factor_enabled',
                                    e.currentTarget.checked,
                                )
                            }
                        />
                        <Badge
                            color={twoFactorEnabled ? 'green' : 'gray'}
                            variant="light"
                        >
                            {twoFactorEnabled
                                ? t('accountSecurity.twoFactorEnabled')
                                : t('accountSecurity.twoFactorDisabled')}
                        </Badge>
                    </Group>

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

                    <Group justify="flex-end">
                        <AppButton
                            type="submit"
                            loading={form.processing}
                            leftSection={<Icon name="shieldCheck" size={16} />}
                        >
                            {t('accountSecurity.twoFactorSave')}
                        </AppButton>
                    </Group>
                </Stack>
            </SectionCard>
        </form>
    );
}
