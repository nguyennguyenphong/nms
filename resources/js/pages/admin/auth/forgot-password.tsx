import { Link, useForm, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';
import { useState } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import TurnstileField from '@/shared/ui/forms/TurnstileField';
import { useTranslation } from '@/shared/i18n';
import { Icon } from '@/shared/ui/icons/Icon';

export default function ForgotPasswordPage() {
    const { t } = useTranslation();
    const { admin } = usePage().props;
    const [turnstileResetKey, setTurnstileResetKey] = useState(0);
    const form = useForm({
        email: '',
        cf_turnstile_response: '',
    });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authForgotPasswordPost, {
            onError: () => setTurnstileResetKey((prev) => prev + 1),
        });
    }

    return (
        <AuthPageLayout
            title={t("layout.auth.forgotPasswordTitle")}
            description={t("layout.auth.forgotPasswordDescription")}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label={t("input.labels.email")}
                        type="email"
                        placeholder={t("input.placeholders.email")}
                        autoComplete="email"
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) => form.setData('email', event.currentTarget.value)}
                    />

                    <Link
                        className="flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                        href={admin.routes.authLogin}
                    >
                        <Icon name="arrowLeft" size={16} />
                        {t("actions.backToLogin")}
                    </Link>

                    <TurnstileField
                        error={form.errors.cf_turnstile_response}
                        resetKey={turnstileResetKey}
                        onTokenChange={(token) => form.setData('cf_turnstile_response', token)}
                    />

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="send" size={18} />}
                    >
                        {t("actions.sendOtp")}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
