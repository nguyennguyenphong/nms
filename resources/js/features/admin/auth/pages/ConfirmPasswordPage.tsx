import { Link, usePage } from '@inertiajs/react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { confirmPasswordFormSchema } from '@/features/admin/auth/schemas/authSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import PasswordField from '@/shared/ui/forms/PasswordField';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ConfirmPasswordPage() {
    const { t } = useTranslation();
    const { admin } = usePage().props;

    const form = useValidatedInertiaForm({
        initialValues: {
            password: '',
            password_confirmation: '',
        },
        schema: confirmPasswordFormSchema,
    });

    const handleSubmit = form.submitWithValidation({
        actionUrl: admin.routes.authConfirmPasswordPost,
        method: 'post',
        visitOptions: {
            onSuccess: () => form.reset(),
        },
    });

    return (
        <AuthPageLayout
            title={t('layout.auth.confirmPasswordTitle')}
            description={t('layout.auth.confirmPasswordDescription')}
        >
            <form onSubmit={handleSubmit}>
                <AppStack>
                    <div className="grid gap-4">
                        <PasswordField
                            label={t(
                                'input.labels.confirmPasswordNewPasswordAgain',
                            )}
                            placeholder={t(
                                'input.placeholders.confirmPasswordNewPasswordAgain',
                            )}
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password}
                            error={form.errors.password}
                            onChange={(event) =>
                                form.setField(
                                    'password',
                                    event.currentTarget.value,
                                )
                            }
                        />

                        <PasswordField
                            label={t(
                                'input.labels.confirmPasswordNewPassword',
                            )}
                            placeholder={t(
                                'input.placeholders.confirmPasswordNewPassword',
                            )}
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password_confirmation}
                            error={form.errors.password_confirmation}
                            onChange={(event) =>
                                form.setField(
                                    'password_confirmation',
                                    event.currentTarget.value,
                                )
                            }
                        />
                    </div>

                    <Link
                        className="flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                        href={admin.routes.authLogin}
                    >
                        <Icon name="arrowLeft" size={16} />
                        {t('actions.backToLogin')}
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="lockCheck" size={18} />}
                    >
                        {t('actions.save')}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
}
