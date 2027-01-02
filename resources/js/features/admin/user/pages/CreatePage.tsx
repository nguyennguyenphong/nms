import { lazy } from 'react';

import type { UserUrls } from '@/features/admin/user/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

export interface UserCreateProps {
    urls: UserUrls & { store: string };
}

const UserForm = lazy(
    () => import('@/features/admin/user/components/UserForm/UserForm'),
);

export default function CreatePage({ urls }: UserCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.userCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.userCreateTitle')}
                    description={t('pageHeader.userCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.users'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createUser') },
                    ]}
                />

                <LazySection height={360}>
                    <UserForm actionUrl={urls.store} cancelUrl={urls.index} />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
