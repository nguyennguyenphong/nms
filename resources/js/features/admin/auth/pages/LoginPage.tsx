import { Link, usePage } from '@inertiajs/react';
import { useState } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { loginFormSchema } from '@/features/admin/auth/schemas/authSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import CheckboxField from '@/shared/ui/forms/CheckboxField';
import PasswordField from '@/shared/ui/forms/PasswordField';
import TextField from '@/shared/ui/forms/TextField';
import TurnstileField from '@/shared/ui/forms/TurnstileField';
import { Icon } from '@/shared/ui/icons/Icon';

export interface LoginPageProps {
    redirectTo?: string | null;
}

export default function LoginPage({ redirectTo }: LoginPageProps) {
    const { t } = useTranslation();
    const { admin } = usePage().props;
    const [turnstileResetKey, setTurnstileResetKey] = useState(0);
    const resolvedRedirect =
        redirectTo ??
        (typeof window !== 'undefined'
            ? new URLSearchParams(window.location.search).get('redirect') ?? ''
            : '');

    const form = useValidatedInertiaForm({
        initialValues: {
            email: '',
            password: '',
            remember: false,
            redirect: resolvedRedirect,
            cf_turnstile_response: '',
        },
        schema: loginFormSchema,
    });

    const handleSubmit = form.submitWithValidation({
        actionUrl: admin.routes.authLoginPost,
        method: 'post',
        visitOptions: {
            onError: () => setTurnstileResetKey((prev) => prev + 1),
        },
    });

    return (
        <AuthPageLayout
            title={t('layout.auth.loginTitle')}
            description={t('layout.auth.loginDescription')}
        >
            <form onSubmit={handleSubmit}>
                <AppStack>
                    <TextField
                        label={t('input.labels.email')}
                        type="email"
                        autoComplete="username"
                        placeholder={t('input.placeholders.email')}
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) =>
                            form.setField('email', event.currentTarget.value)
                        }
                    />

                    <PasswordField
                        label={t('input.labels.password')}
                        placeholder={t('input.placeholders.password')}
                        autoComplete="current-password"
                        required
                        value={form.data.password}
                        error={form.errors.password}
                        onChange={(event) =>
                            form.setField('password', event.currentTarget.value)
                        }
                    />

                    <AppGroup justify="space-between" align="center">
                        <CheckboxField
                            label={t('input.labels.rememberMe')}
                            checked={form.data.remember}
                            onChange={(event) =>
                                form.setField(
                                    'remember',
                                    event.currentTarget.checked,
                                )
                            }
                        />
                        <Link
                            className="text-sm font-medium text-blue-700 underline-offset-4 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            {t('input.labels.forgotPassword')}
                        </Link>
                    </AppGroup>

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
                        rightSection={<Icon name="arrowRight" size={18} />}
                    >
                        {t('actions.login')}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
}
