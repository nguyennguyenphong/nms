import type { SyntheticEvent } from 'react';
import { memo, useMemo } from 'react';

import {
    ACCOUNT_PASSWORD_MAX_LENGTH,
    ACCOUNT_PASSWORD_MIN_LENGTH,
} from '@/features/admin/account/constants';
import type { AccountPasswordFormData } from '@/features/admin/account/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import {
    AppButton,
    AppGrid,
    AppGroup,
    AppProgress,
    AppStack,
    AppText,
    SectionCard,
} from '@/shared/ui';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { Icon } from '@/shared/ui/icons/Icon';

interface AccountPasswordFormProps {
    form: ValidatedInertiaFormReturn<AccountPasswordFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

function AccountPasswordFormComponent({
    form,
    onSubmit,
}: AccountPasswordFormProps) {
    const { t } = useTranslation();

    const passwordChecks = useMemo(() => {
        const value = form.data.password;

        return [
            {
                key: 'length',
                label: t('accountSecurity.passwordRuleLength'),
                passed:
                    value.length >= ACCOUNT_PASSWORD_MIN_LENGTH &&
                    value.length <= ACCOUNT_PASSWORD_MAX_LENGTH,
            },
            {
                key: 'upper',
                label: t('accountSecurity.passwordRuleUppercase'),
                passed: /[A-Z]/.test(value),
            },
            {
                key: 'lower',
                label: t('accountSecurity.passwordRuleLowercase'),
                passed: /[a-z]/.test(value),
            },
            {
                key: 'number',
                label: t('accountSecurity.passwordRuleNumber'),
                passed: /[0-9]/.test(value),
            },
            {
                key: 'symbol',
                label: t('accountSecurity.passwordRuleSymbol'),
                passed: /[^A-Za-z0-9]/.test(value),
            },
        ];
    }, [form.data.password, t]);

    const passedCount = useMemo(
        () => passwordChecks.filter((rule) => rule.passed).length,
        [passwordChecks],
    );

    const strengthColor =
        passedCount <= 2 ? 'red' : passedCount <= 4 ? 'yellow' : 'teal';

    return (
        <form onSubmit={onSubmit}>
            <SectionCard
                title={t('cards.accountPasswordTitle')}
                description={t('cards.accountPasswordDescription')}
            >
                <AppStack gap="md">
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
                                    form.setField(
                                        'current_password',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <PasswordField
                                required
                                minLength={ACCOUNT_PASSWORD_MIN_LENGTH}
                                maxLength={ACCOUNT_PASSWORD_MAX_LENGTH}
                                label={t('accountSecurity.newPassword')}
                                placeholder={t(
                                    'accountSecurity.newPasswordPlaceholder',
                                )}
                                value={form.data.password}
                                error={form.errors.password}
                                onChange={(e) =>
                                    form.setField(
                                        'password',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                        <AppGrid.Col span={{ base: 12, md: 6 }}>
                            <PasswordField
                                required
                                minLength={ACCOUNT_PASSWORD_MIN_LENGTH}
                                maxLength={ACCOUNT_PASSWORD_MAX_LENGTH}
                                label={t('accountSecurity.confirmPassword')}
                                placeholder={t(
                                    'accountSecurity.confirmPasswordPlaceholder',
                                )}
                                value={form.data.password_confirmation}
                                error={form.errors.password_confirmation}
                                onChange={(e) =>
                                    form.setField(
                                        'password_confirmation',
                                        e.currentTarget.value,
                                    )
                                }
                            />
                        </AppGrid.Col>
                    </AppGrid>

                    {form.data.password.length > 0 && (
                        <AppStack gap="xs">
                            <AppProgress
                                value={
                                    (passedCount / passwordChecks.length) * 100
                                }
                                color={strengthColor}
                            />
                            <AppGroup gap="md" wrap="wrap">
                                {passwordChecks.map((rule) => (
                                    <AppGroup key={rule.key} gap={4}>
                                        <Icon
                                            name={
                                                rule.passed
                                                    ? 'check'
                                                    : 'circleX'
                                            }
                                            size={13}
                                        />
                                        <AppText
                                            size="xs"
                                            c={rule.passed ? 'teal' : 'dimmed'}
                                            fw={rule.passed ? 500 : 400}
                                        >
                                            {rule.label}
                                        </AppText>
                                    </AppGroup>
                                ))}
                            </AppGroup>
                        </AppStack>
                    )}

                    <AppGroup justify="flex-end">
                        <AppButton
                            type="submit"
                            loading={form.processing}
                            leftSection={<Icon name="lockCheck" size={16} />}
                        >
                            {t('accountSecurity.updatePassword')}
                        </AppButton>
                    </AppGroup>
                </AppStack>
            </SectionCard>
        </form>
    );
}

const AccountPasswordForm = memo(AccountPasswordFormComponent);

export default AccountPasswordForm;
