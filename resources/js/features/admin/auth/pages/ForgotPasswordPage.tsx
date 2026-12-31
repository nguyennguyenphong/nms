import { Link, usePage } from '@inertiajs/react';
import { useState } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { forgotPasswordFormSchema } from '@/features/admin/auth/schemas/authSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import TurnstileField from '@/shared/ui/forms/TurnstileField';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ForgotPasswordPage() {
    const { t } = useTranslation();
    const { admin } = usePage().props;
    const [turnstileResetKey, setTurnstileResetKey] = useState(0);

    const form = useValidatedInertiaForm({
        initialValues: {
            email: '',
            cf_turnstile_response: '',
        },
        schema: forgotPasswordFormSchema,
    });

    const handleSubmit = form.submitWithValidation({
        actionUrl: admin.routes.authForgotPasswordPost,
        method: 'post',
        visitOptions: {
            onError: () => setTurnstileResetKey((prev) => prev + 1),
        },
    });

    return (
        <AuthPageLayout
            title={t('layout.auth.forgotPasswordTitle')}
            description={t('layout.auth.forgotPasswordDescription')}
        >
            <form onSubmit={handleSubmit}>
                <AppStack>
                    <TextField
                        label={t('input.labels.email')}
                        type="email"
                        placeholder={t('input.placeholders.email')}
                        autoComplete="email"
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) =>
                            form.setField('email', event.currentTarget.value)
                        }
                    />

                    <Link
                        className="flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                        href={admin.routes.authLogin}
                    >
                        <Icon name="arrowLeft" size={16} />
                        {t('actions.backToLogin')}
                    </Link>

                    <TurnstileField
                        error={form.errors.cf_turnstile_response}
                        resetKey={turnstileResetKey}
                        onTokenChange={(token) =>
                            form.setField('cf_turnstile_response', token)
                        }
                    />

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="send" size={18} />}
                    >
                        {t('actions.sendOtp')}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
}
