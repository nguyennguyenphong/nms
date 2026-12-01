import { Link, useForm, usePage } from '@inertiajs/react';
import { Button, Group, Stack } from '@mantine/core';
import { IconArrowLeft, IconRefresh, IconShieldCheck } from '@tabler/icons-react';
import type { FormEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import TextField from '@/shared/ui/forms/TextField';

interface VerifyOtpPageProps {
    email: string;
}

export default function VerifyOtpPage({ email }: VerifyOtpPageProps) {
    const { admin } = usePage<AdminSharedProps>().props;
    const form = useForm({ otp: '' });
    const resendForm = useForm({});

    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authVerifyOtpPost);
    }

    function resendOtp() {
        resendForm.post(admin.routes.authResendOtp, { preserveScroll: true });
    }

    return (
        <AuthPageLayout
            eyebrow="Bước 2 / 3 · Xác minh email"
            title="Nhập mã OTP"
            description={`Nếu email thuộc tài khoản quản trị, mã gồm 6 chữ số sẽ được gửi đến ${email}.`}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label="Mã xác thực"
                        placeholder="000000"
                        inputMode="numeric"
                        autoComplete="one-time-code"
                        maxLength={6}
                        autoFocus
                        required
                        value={form.data.otp}
                        error={form.errors.otp}
                        onChange={(event) => form.setData('otp', event.currentTarget.value.replace(/\D/g, '').slice(0, 6))}
                    />

                    <Group justify="space-between" gap="sm">
                        <Link
                            className="flex items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            <IconArrowLeft size={16} />
                            Đổi email
                        </Link>
                        <Button
                            type="button"
                            variant="subtle"
                            size="compact-sm"
                            loading={resendForm.processing}
                            leftSection={<IconRefresh size={15} />}
                            onClick={resendOtp}
                        >
                            Gửi lại mã
                        </Button>
                    </Group>

                    <Button
                        type="submit"
                        fullWidth
                        size="md"
                        loading={form.processing}
                        rightSection={<IconShieldCheck size={18} />}
                    >
                        Xác nhận OTP
                    </Button>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
