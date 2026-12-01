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
    const { admin } = usePage<AdminSharedProps>().props;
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
            title="Đăng nhập"
            description="Đăng nhập để truy cập hệ thống quản trị."
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label="Địa chỉ email"
                        type="email"
                        autoComplete="username"
                        placeholder='Nhập địa chỉ email'
                        autoFocus
                        required
                        value={form.data.email}
                        error={form.errors.email}
                        onChange={(event) => form.setData('email', event.currentTarget.value)}
                    />

                    <PasswordField
                        label="Mật khẩu"
                        placeholder="Nhập mật khẩu"
                        autoComplete="current-password"
                        required
                        value={form.data.password}
                        error={form.errors.password}
                        onChange={(event) => form.setData('password', event.currentTarget.value)}
                    />

                    <Group justify="space-between" align="center">
                        <CheckboxField
                            label="Ghi nhớ đăng nhập"
                            checked={form.data.remember}
                            onChange={(event) => form.setData('remember', event.currentTarget.checked)}
                        />
                        <Link
                            className="text-sm font-medium text-blue-700 underline-offset-4 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            Quên mật khẩu?
                        </Link>
                    </Group>

                    <AppButton
                        type="submit"
                        fullWidth
                        size="md"
                        loading={form.processing}
                        rightSection={<IconArrowRight size={18} />}
                    >
                        Đăng nhập
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
} 
