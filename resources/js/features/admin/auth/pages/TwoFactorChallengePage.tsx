import { Link, useForm } from '@inertiajs/react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { otpFormSchema } from '@/features/admin/auth/schemas/authSchema';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';

export interface TwoFactorChallengePageProps {
    email: string;
    urls: {
        verify: string;
        resend: string;
        login: string;
    };
}

export default function TwoFactorChallengePage({
    email,
    urls,
}: TwoFactorChallengePageProps) {
    const { t } = useTranslation();
    const form = useValidatedInertiaForm({
        initialValues: { otp: '' },
        schema: otpFormSchema,
    });
    const resendForm = useForm({});

    const handleSubmit = form.submitWithValidation({
        actionUrl: urls.verify,
        method: 'post',
    });

    function resendOtp() {
        if (resendForm.processing) {
            return;
        }
        resendForm.post(urls.resend, { preserveScroll: true });
    }

    return (
        <AuthPageLayout
            title={t('user.twoFactorTitle')}
            description={t('user.twoFactorDescription', { email })}
        >
            <form onSubmit={handleSubmit}>
                <AppStack>
                    <TextField
                        label={t('user.twoFactorOtpLabel')}
                        placeholder={t('user.twoFactorOtpPlaceholder')}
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
                            href={urls.login}
                        >
                            <Icon name="arrowLeft" size={16} />
                            {t('user.twoFactorBackToLogin')}
                        </Link>
                        <AppButton
                            type="button"
                            variant="light"
                            loading={resendForm.processing}
                            leftSection={<Icon name="refresh" size={15} />}
                            onClick={resendOtp}
                        >
                            {t('user.twoFactorResend')}
                        </AppButton>
                    </AppGroup>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        leftSection={<Icon name="shieldCheck" size={16} />}
                    >
                        {t('user.twoFactorVerify')}
                    </AppButton>
                </AppStack>
            </form>
        </AuthPageLayout>
    );
}
