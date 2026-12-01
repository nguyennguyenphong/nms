import { Link, useForm, usePage } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import { IconArrowRight } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import TextField from '@/shared/ui/forms/TextField';
import PasswordField from '@/shared/ui/forms/PasswordField';
import AppButton from '@/shared/ui/actions/AppButton';
import CheckboxField from '@/shared/ui/forms/CheckboxField';

export default function LoginPage() {
    const { admin, translations } = usePage<AdminSharedProps>().props;
    const { login } = translations.admin;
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
            title={login.title}
            description={login.description}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label={login.email}
                        type="email"
                        autoComplete="username"
                        placeholder={login.email_placeholder}
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) => form.setData('email', event.currentTarget.value)}
                    />

                    <PasswordField
                        label={login.password}
                        placeholder={login.password_placeholder}
                        autoComplete="current-password"
                        required
                        value={form.data.password}
                        error={form.errors.password}
                        onChange={(event) => form.setData('password', event.currentTarget.value)}
                    />

                    <Group justify="space-between" align="center">
                        <CheckboxField
                            label={login.remember}
                            checked={form.data.remember}
                            onChange={(event) => form.setData('remember', event.currentTarget.checked)}
                        />
                        <Link
                            className="text-sm font-medium text-blue-700 underline-offset-4 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            {login.forgot_password}
                        </Link>
                    </Group>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconArrowRight size={18} />}
                    >
                        {login.submit}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
} 
