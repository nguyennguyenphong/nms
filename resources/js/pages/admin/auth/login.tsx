import { Link, useForm, usePage } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import { IconArrowRight } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import TextField from '@/shared/ui/forms/TextField';
import PasswordField from '@/shared/ui/forms/PasswordField';
import AppButton from '@/shared/ui/actions/AppButton';
import CheckboxField from '@/shared/ui/forms/CheckboxField';
import { useTranslation } from '@/shared/i18n';

export default function LoginPage() {
    const { t } = useTranslation();
    const { admin } = usePage().props;
    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authLoginPost);
    }

    return (
        <AuthPageLayout
            title={t("layout.auth.loginTitle")}
            description={t("layout.auth.loginDescription")}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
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

                    <Group justify="space-between" align="center">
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
                    </Group>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconArrowRight size={18} />}
                    >
                        {t("actions.login")}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
} 
