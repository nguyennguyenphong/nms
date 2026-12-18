import { Link, useForm } from '@inertiajs/react';
import { AppGroup, AppStack } from '@/shared/ui';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import TextField from '@/shared/ui/forms/TextField';
import { Icon } from '@/shared/ui/icons/Icon';

interface TwoFactorChallengePageProps {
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
    const form = useForm({ otp: '' });
    const resendForm = useForm({});

    function submit(event: SyntheticEvent<HTMLFormElement>) {
        event.preventDefault();
        form.post(urls.verify);
    }

    function resendOtp() {
        resendForm.post(urls.resend, { preserveScroll: true });
    }

    return (
        <AuthPageLayout
            title={t('user.twoFactorTitle')}
            description={t('user.twoFactorDescription', { email })}
        >
            <form onSubmit={submit}>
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
                            form.setData(
                                'otp',
                                event.currentTarget.value.replace(/\D/g, '').slice(0, 6),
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
