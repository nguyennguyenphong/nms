import { Link, useForm, usePage } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import TextField from '@/shared/ui/forms/TextField';
import PasswordField from '@/shared/ui/forms/PasswordField';
import TurnstileField from '@/shared/ui/forms/TurnstileField';
import AppButton from '@/shared/ui/actions/AppButton';
import CheckboxField from '@/shared/ui/forms/CheckboxField';
import { useTranslation } from '@/shared/i18n';
import { Icon } from '@/shared/ui/icons/Icon';

interface LoginPageProps {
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
    const form = useForm({
        email: '',
        password: '',
        remember: false,
        redirect: resolvedRedirect,
        cf_turnstile_response: '',
    });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authLoginPost, {
            onError: () => setTurnstileResetKey((prev) => prev + 1),
        });
    }

    return (
        <AuthPageLayout
            title={t("layout.auth.loginTitle")}
            description={t("layout.auth.loginDescription")}
        >
            <form onSubmit={submit}>
                <AppStack>
                    <TextField
                        label={t("input.labels.email")}
                        type="email"
                        autoComplete="username"
                        placeholder={t("input.placeholders.email")}
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) => form.setData('email', event.currentTarget.value)}
                    />

                    <PasswordField
                        label={t("input.labels.password")}
                        placeholder={t("input.placeholders.password")}
                        autoComplete="current-password"
                        required
                        value={form.data.password}
                        error={form.errors.password}
                        onChange={(event) => form.setData('password', event.currentTarget.value)}
                    />

                    <AppGroup justify="space-between" align="center">
                        <CheckboxField
                            label={t("input.labels.rememberMe")}
                            checked={form.data.remember}
                            onChange={(event) => form.setData('remember', event.currentTarget.checked)}
                        />
                        <Link
                            className="text-sm font-medium text-blue-700 underline-offset-4 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            {t("input.labels.forgotPassword")}
                        </Link>
                    </AppGroup>

                    <TurnstileField
                        error={form.errors.cf_turnstile_response}
                        resetKey={turnstileResetKey}
                        onTokenChange={(token) => form.setData('cf_turnstile_response', token)}
                    />

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="arrowRight" size={18} />}
                    >
                        {t("actions.login")}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
} 
