import type { SyntheticEvent } from 'react';
import { memo } from 'react';

import type { AccountTwoFactorFormData } from '@/features/admin/account/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppButton,
    AppGroup,
    AppStack,
    SectionCard,
    SwitchField,
} from '@/shared/ui';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { Icon } from '@/shared/ui/icons/Icon';

interface AccountTwoFactorFormProps {
    twoFactorEnabled: boolean;
    form: ValidatedInertiaFormReturn<AccountTwoFactorFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

function AccountTwoFactorFormComponent({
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
                <AppStack gap="md">
                    <AppGroup justify="space-between">
                        <SwitchField
                            label={t('accountSecurity.twoFactorToggleLabel')}
                            description={t(
                                'accountSecurity.twoFactorDescription',
                            )}
                            checked={form.data.two_factor_enabled}
                            error={form.errors.two_factor_enabled}
                            onChange={(e) =>
                                form.setField(
                                    'two_factor_enabled',
                                    e.currentTarget.checked,
                                )
                            }
                        />
                        <AppBadge
                            color={twoFactorEnabled ? 'green' : 'gray'}
                            variant="light"
                        >
                            {twoFactorEnabled
                                ? t('accountSecurity.twoFactorEnabled')
                                : t('accountSecurity.twoFactorDisabled')}
                        </AppBadge>
                    </AppGroup>

                    <PasswordField
                        required
                        label={t('accountSecurity.currentPassword')}
                        placeholder={t(
                            'accountSecurity.currentPasswordPlaceholder',
                        )}
                        value={form.data.current_password}
                        error={form.errors.current_password}
                        onChange={(e) =>
                            form.setField(
                                'current_password',
                                e.currentTarget.value,
                            )
                        }
                    />

                    <AppGroup justify="flex-end">
                        <AppButton
                            type="submit"
                            loading={form.processing}
                            leftSection={<Icon name="shieldCheck" size={16} />}
                        >
                            {t('accountSecurity.twoFactorSave')}
                        </AppButton>
                    </AppGroup>
                </AppStack>
            </SectionCard>
        </form>
    );
}

const AccountTwoFactorForm = memo(AccountTwoFactorFormComponent);

export default AccountTwoFactorForm;
