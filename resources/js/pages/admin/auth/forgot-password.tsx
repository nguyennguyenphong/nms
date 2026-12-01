import { Link, useForm, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { IconArrowLeft, IconMailForward } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';

export default function ForgotPasswordPage() {
    const { admin } = usePage<AdminSharedProps>().props;
    const form = useForm({ email: '' });

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authForgotPasswordPost);
    }

    return (
        <AuthPageLayout
            eyebrow="Bước 1 / 3 · Khôi phục tài khoản"
            title="Quên mật khẩu?"
            description="Nhập email quản trị của bạn. Nếu tài khoản đủ điều kiện, chúng tôi sẽ gửi mã xác thực."
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label="Địa chỉ email"
                        type="email"
                        placeholder="name@example.com"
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
                        Quay lại đăng nhập
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconMailForward size={18} />}
                    >
                        Gửi mã OTP
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
