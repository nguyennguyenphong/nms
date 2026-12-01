import { Link, useForm, usePage } from '@inertiajs/react';
import { PasswordInput, Stack } from '@mantine/core';
import { IconArrowLeft, IconLockCheck } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';

export default function ConfirmPasswordPage() {
    const { admin } = usePage<AdminSharedProps>().props;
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
            eyebrow="Bước 3 / 3 · Bảo vệ tài khoản"
            title="Đặt lại mật khẩu"
            description="Tạo mật khẩu mới có ít nhất 8 ký tự để hoàn tất khôi phục tài khoản."
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <div className="grid gap-4">
                        <PasswordInput
                            label="Mật khẩu mới"
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password}
                            error={form.errors.password}
                            onChange={(event) => form.setData('password', event.currentTarget.value)}
                        />

                        <PasswordInput
                            label="Xác nhận mật khẩu mới"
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
                        Quay lại đăng nhập
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconLockCheck size={18} />}
                    >
                        Lưu mật khẩu mới
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
