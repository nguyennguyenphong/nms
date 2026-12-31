import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useAccountSettings } from '@/features/admin/account/hooks';
import type { AccountSettingsProps } from '@/features/admin/account/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import { Icon } from '@/shared/ui/icons/Icon';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const AccountSettingsForm = lazy(
    () =>
        import(
            '@/features/admin/account/components/AccountSettingsForm/AccountSettingsForm'
        ),
);

export default function SettingsPage({ account, urls }: AccountSettingsProps) {
    const { t } = useTranslation();
    const { form, handleSubmit } = useAccountSettings(account, urls);

    return (
        <AdminLayout title={t('pageHeader.accountSettingsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.accountSettingsTitle')}
                    description={t('pageHeader.accountSettingsDescription')}
                    breadcrumbs={[
                        {
                            label: t('pageHeader.breadcrumbs.dashboard'),
                            href: urls.dashboard,
                        },
                        { label: t('pageHeader.breadcrumbs.accountSettings') },
                    ]}
                    actions={
                        <AppButton
                            variant="default"
                            leftSection={<Icon name="shieldCheck" size={16} />}
                            onClick={() => router.visit(urls.security)}
                        >
                            {t('layout.header.security')}
                        </AppButton>
                    }
                />

                <LazySection height={360}>
                    <AccountSettingsForm
                        account={account}
                        urls={urls}
                        form={form}
                        onSubmit={handleSubmit}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
