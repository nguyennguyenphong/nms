import { lazy } from 'react';

import type { UserItem, UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export interface UserShowProps {
    item: UserItem;
    urls: UserUrls & { update: string };
}

const UserForm = lazy(
    () => import('@/features/admin/user/components/UserForm/UserForm'),
);

export default function ShowPage({ item, urls }: UserShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.userDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.userDetailTitle')}
                    description={t('pageHeader.userDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: item.username },
                    ]}
                />

                <LazySection height={360}>
                    <UserForm
                        item={item}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        lockUrl={urls.lock}
                        resetPasswordUrl={urls.resetPassword}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
