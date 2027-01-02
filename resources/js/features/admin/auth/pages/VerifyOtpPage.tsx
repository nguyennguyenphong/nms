import { Link, useForm, usePage } from '@inertiajs/react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { otpFormSchema } from '@/features/admin/auth/schemas/authSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';

export interface VerifyOtpPageProps {
    email: string;
}

export default function VerifyOtpPage({ email }: VerifyOtpPageProps) {
    const { t } = useTranslation();
    const { admin } = usePage().props;
    const form = useValidatedInertiaForm({
        initialValues: { otp: '' },
        schema: otpFormSchema,
    });
    const resendForm = useForm({});

    const handleSubmit = form.submitWithValidation({
        actionUrl: admin.routes.authVerifyOtpPost,
        method: 'post',
    });

    function resendOtp() {
        if (resendForm.processing) {
            return;
        }
        resendForm.post(admin.routes.authResendOtp, { preserveScroll: true });
    }

    return (
        <AuthPageLayout
            title={t('layout.auth.verifyOtpTitle')}
            description={t('layout.auth.verifyOtpDescription').replace(
                ':email',
                email,
            )}
        >
            <form onSubmit={handleSubmit}>
                <AppStack>
                    <TextField
                        label={t('input.labels.otp')}
                        placeholder={t('input.placeholders.otp')}
                        inputMode="numeric"
                        autoComplete="one-time-code"
                        maxLength={6}
                        minLength={6}
                        autoFocus
                        required
                        value={form.data.otp}
                        error={form.errors.otp}
                        onChange={(event) =>
                            form.setField(
                                'otp',
                                event.currentTarget.value
                                    .replace(/\D/g, '')
                                    .slice(0, 6),
                            )
                        }
                    />

                    <AppGroup justify="space-between" gap="sm">
                        <Link
                            className="flex items-center gap-2 text-sm font-medium text-slate-600 underline-offset-4 hover:text-blue-700 hover:underline"
                            href={admin.routes.authForgotPassword}
                        >
                            <Icon name="arrowLeft" size={16} />
                            {t('actions.changeEmail')}
                        </Link>
                        <AppButton
                            type="button"
                            variant="light"
                            loading={resendForm.processing}
                            leftSection={<Icon name="refresh" size={15} />}
                            onClick={resendOtp}
                        >
                            {t('actions.resendOtp')}
                        </AppButton>
                    </AppGroup>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="shieldCheck" size={18} />}
                    >
                        {t('actions.confirmOtp')}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
}
