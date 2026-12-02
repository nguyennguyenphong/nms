import { Link, useForm, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { IconArrowLeft, IconMailForward } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';

export default function ForgotPasswordPage() {
    const { admin, translations } = usePage<AdminSharedProps>().props;
    const { forgot_password: forgotPassword } = translations.admin;
    const form = useForm({ email: '' });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authForgotPasswordPost);
    }

    return (
        <AuthPageLayout
            eyebrow={forgotPassword.eyebrow}
            title={forgotPassword.title}
            description={forgotPassword.description}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label={forgotPassword.email}
                        type="email"
                        placeholder={forgotPassword.email_placeholder}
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
                        <IconArrowLeft size={16} />
                        {forgotPassword.back_to_login}
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconMailForward size={18} />}
                    >
                        {forgotPassword.send_otp}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
