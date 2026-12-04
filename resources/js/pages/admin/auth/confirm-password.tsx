import { Link, useForm, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import type { SyntheticEvent } from 'react';

import AuthPageLayout from '@/features/admin/auth/components/AuthPageLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { useTranslation } from '@/shared/i18n';
import { Icon } from '@/shared/ui/icons/Icon';
import PasswordField from '@/shared/ui/forms/PasswordField';

export default function ConfirmPasswordPage() {
    const { t } = useTranslation();
    const { admin } = usePage().props;;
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
            title={t("layout.auth.confirmPasswordTitle")}
            description={t("layout.auth.confirmPasswordDescription")}
        >
            <form onSubmit={submit}>
                <Stack gap="md">
                    <div className="grid gap-4">
                        <PasswordField
                            label={t("input.labels.confirmPasswordNewPasswordAgain")}
                            placeholder={t("input.placeholders.confirmPasswordNewPasswordAgain")}
                            autoComplete="new-password"
                            minLength={8}
                            required
                            value={form.data.password}
                            error={form.errors.password}
                            onChange={(event) => form.setData('password', event.currentTarget.value)}
                        />

                        <PasswordField
                            label={t("input.labels.confirmPasswordNewPassword")}
                            placeholder={t("input.placeholders.confirmPasswordNewPassword")}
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
                        <Icon name="arrowLeft" size={16} />
                        {t("actions.backToLogin")}
                    </Link>

                    <AppButton
                        type="submit"
                        fullWidth
                        loading={form.processing}
                        rightSection={<Icon name="lockCheck" size={18} />}
                    >
                        {t("actions.save")}
                    </AppButton>
                </Stack>
            </form>
        </AuthPageLayout>
    );
}
