import { Link, useForm, usePage } from '@inertiajs/react';
import { Group, Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';
import { useTranslation } from '@/shared/i18n';

interface VerifyOtpPageProps {
    email: string;
}

export default function VerifyOtpPage({ email }: VerifyOtpPageProps) {
    const { t } = useTranslation();
    const { admin } = usePage().props;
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
            title={t("layout.auth.verifyOtpTitle")}
            description={t("layout.auth.verifyOtpDescription").replace(':email', email)}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <TextField
                        label={t("input.labels.otp")}
                        placeholder={t("input.placeholders.otp")}
                        inputMode="numeric"
                        autoComplete="one-time-code"
                        maxLength={6}
                        minLength={6}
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
                            <Icon name="arrowLeft" size={16} />
                            {t("actions.changeEmail")}
                        </Link>
                        <AppButton
                            type="button"
                            variant="subtle"
                            loading={resendForm.processing}
                            leftSection={<Icon name="refresh" size={15} />}
                            onClick={resendOtp}
                        >
                            {t("actions.resendOtp")}
                        </AppButton>
                    </Group>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="shieldCheck" size={18} />}
                    >
                        {t("actions.confirmOtp")}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
