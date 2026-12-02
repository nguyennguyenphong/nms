import { Link, useForm, usePage } from '@inertiajs/react';
import { PasswordInput, Stack } from '@mantine/core';
import { IconArrowLeft, IconLockCheck } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';

export default function ConfirmPasswordPage() {
    const { admin, translations } = usePage<AdminSharedProps>().props;
    const { confirm_password: confirmPassword } = translations.admin;
    const form = useForm({
        password: '',
        password_confirmation: '',
    });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authConfirmPasswordPost, {
            onSuccess: () => form.reset(),
        });
    }

    return (
        <AuthPageLayout
            eyebrow={confirmPassword.eyebrow}
            title={confirmPassword.title}
            description={confirmPassword.description}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <div className="grid gap-4">
                        <PasswordInput
                            label={confirmPassword.new_password}
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password}
                            error={form.errors.password}
                            onChange={(event) => form.setData('password', event.currentTarget.value)}
                        />

                        <PasswordInput
                            label={confirmPassword.confirm_new_password}
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password_confirmation}
                            error={form.errors.password_confirmation}
                            onChange={(event) => form.setData('password_confirmation', event.currentTarget.value)}
                        />
                    </div>

                    <Link
                        className="flex w-fit items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                        href={admin.routes.authLogin}
                    >
                        <IconArrowLeft size={16} />
                        {confirmPassword.back_to_login}
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconLockCheck size={18} />}
                    >
                        {confirmPassword.save}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
