import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useAccountSecurity } from '@/features/admin/account/hooks';
import type { AccountSecurityProps } from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const AccountPasswordForm = lazy(
    () =>
        import('@/features/admin/account/components/AccountPasswordForm'),
);
const AccountTwoFactorForm = lazy(
    () =>
        import('@/features/admin/account/components/AccountTwoFactorForm'),
);
const AccountSessionsList = lazy(
    () =>
        import('@/features/admin/account/components/AccountSessionsList'),
);

export default function AccountSecurity({
    account,
    sessions,
    urls,
}: AccountSecurityProps) {
    const { t } = useTranslation();
    const {
        passwordForm,
        twoFactorForm,
        revokingAll,
        revokingSessionId,
        confirmRevokeAllOpened,
        handlePasswordSubmit,
        handleTwoFactorSubmit,
        handleRevokeSession,
        openConfirmRevokeAll,
        closeConfirmRevokeAll,
        handleRevokeAllSessions,
    } = useAccountSecurity(account, urls);

    return (
        <AdminLayout title={t('pageHeader.accountSecurityTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.accountSecurityTitle')}
                    description={t('pageHeader.accountSecurityDescription')}
                    breadcrumbs={[
                        {
                            label: t('pageHeader.breadcrumbs.dashboard'),
                            href: urls.dashboard,
                        },
                        { label: t('pageHeader.breadcrumbs.accountSecurity') },
                    ]}
                    actions={
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="settings" size={16} />}
                            onClick={() => router.visit(urls.settings)}
                        >
                            {t('layout.header.settings')}
                        </AppButton>
                    }
                />

                <LazySection height={260}>
                    <AccountPasswordForm
                        form={passwordForm}
                        onSubmit={handlePasswordSubmit}
                    />
                </LazySection>

                <LazySection height={220}>
                    <AccountTwoFactorForm
                        twoFactorEnabled={account.two_factor_enabled}
                        form={twoFactorForm}
                        onSubmit={handleTwoFactorSubmit}
                    />
                </LazySection>

                <LazySection height={240}>
                    <AccountSessionsList
                        account={account}
                        sessions={sessions}
                        revokingAll={revokingAll}
                        revokingSessionId={revokingSessionId}
                        confirmRevokeAllOpened={confirmRevokeAllOpened}
                        onRevokeSession={handleRevokeSession}
                        onOpenConfirmRevokeAll={openConfirmRevokeAll}
                        onCloseConfirmRevokeAll={closeConfirmRevokeAll}
                        onConfirmRevokeAll={handleRevokeAllSessions}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
