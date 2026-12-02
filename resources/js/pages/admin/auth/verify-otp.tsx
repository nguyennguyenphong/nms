import { Link, useForm, usePage } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import { IconArrowLeft, IconRefresh, IconShieldCheck } from '@tabler/icons-react';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import type { AdminSharedProps } from '@/shared/types/admin';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';

interface VerifyOtpPageProps {
    email: string;
}

export default function VerifyOtpPage({ email }: VerifyOtpPageProps) {
    const { admin, translations } = usePage<AdminSharedProps>().props;
    const { verify_otp: verifyOtp } = translations.admin;
    const form = useForm({ otp: '' });
    const resendForm = useForm({});

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(admin.routes.authVerifyOtpPost);
    }

    function resendOtp() {
        resendForm.post(admin.routes.authResendOtp, { preserveScroll: true });
    }

    return (
        <AuthPageLayout
            eyebrow={verifyOtp.eyebrow}
            title={verifyOtp.title}
            description={verifyOtp.description.replace(':email', email)}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label={verifyOtp.code}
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
                            {verifyOtp.change_email}
                        </Link>
                        <AppButton
                            type="button"
                            variant="subtle"
                            loading={resendForm.processing}
                            leftSection={<IconRefresh size={15} />}
                            onClick={resendOtp}
                        >
                            {verifyOtp.resend}
                        </AppButton>
                    </Group>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<IconShieldCheck size={18} />}
                    >
                        {verifyOtp.confirm}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
